<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Notifications\PaymentRejectedNotification;
use App\Notifications\PaymentVerifiedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status', 'pending');
        $payments = Payment::query()
            ->whereNotNull('proof_path')
            ->with(['invoice.user', 'invoice.registration.event', 'bankAccount', 'verifier'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments.verify', compact('payments', 'status'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['invoice.user', 'invoice.registration.event', 'bankAccount', 'verifier']);
        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->status === PaymentStatus::Pending, 422, 'Pembayaran tidak dalam status pending.');

        $data = $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($payment, $data, $request) {
            $payment->update([
                'status'      => PaymentStatus::Success,
                'paid_at'     => now(),
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'admin_notes' => $data['admin_notes'] ?? null,
            ]);

            $invoice = $payment->invoice;
            $invoice->update([
                'status'  => InvoiceStatus::Paid->value,
                'paid_at' => now(),
            ]);

            if ($invoice->registration) {
                $reg = $invoice->registration;
                $updates = [
                    'payment_status' => 'paid',
                    'paid_amount'    => $invoice->total,
                ];

                // Auto-approve registrasi saat pembayaran terverifikasi (kecuali sudah rejected/cancelled)
                $currentRegStatus = $reg->status?->value ?? $reg->status;
                if (in_array($currentRegStatus, ['pending', 'draft', 'expired'])) {
                    $updates['status']      = \App\Enums\RegistrationStatus::Approved->value;
                    $updates['approved_at'] = now();
                    $updates['approved_by'] = $request->user()->id;
                }

                $reg->update($updates);

                // Tulis status log kalau status berubah
                if (isset($updates['status'])) {
                    $reg->statusLogs()->create([
                        'from_status' => $currentRegStatus,
                        'to_status'   => \App\Enums\RegistrationStatus::Approved->value,
                        'user_id'     => $request->user()->id,
                        'note'        => 'Auto-approve setelah pembayaran diverifikasi.',
                    ]);
                }
            }
        });

        // Invalidate polling cache supaya user dapat status terbaru
        \Illuminate\Support\Facades\Cache::forget("invoice.status.{$payment->invoice_id}");

        $payment->load('invoice.user', 'invoice.registration.event', 'bankAccount');
        $payment->invoice?->user?->notify(new PaymentVerifiedNotification($payment));

        // Notify registration approved too (so user dapat email + in-app notification)
        if ($payment->invoice?->registration && ($payment->invoice->registration->status?->value === 'approved')) {
            $payment->invoice->user?->notify(new \App\Notifications\RegistrationApprovedNotification($payment->invoice->registration));
        }

        return redirect()->route('admin.payments.verify')
            ->with('success', 'Pembayaran disetujui, invoice lunas & email notifikasi terkirim.');
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->status === PaymentStatus::Pending, 422, 'Pembayaran tidak dalam status pending.');

        $data = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($payment, $data, $request) {
            $payment->update([
                'status'           => PaymentStatus::Failed,
                'verified_by'      => $request->user()->id,
                'verified_at'      => now(),
                'rejection_reason' => $data['rejection_reason'],
            ]);

            // Perpanjang due_date invoice 24 jam dari sekarang agar peserta punya waktu upload ulang
            $invoice = $payment->invoice;
            if ($invoice && in_array($invoice->status->value ?? $invoice->status, ['unpaid', 'expired'])) {
                $invoice->update([
                    'status'   => InvoiceStatus::Unpaid->value,
                    'due_date' => now()->addDay(),
                ]);
                if ($invoice->registration && in_array($invoice->registration->status->value ?? $invoice->registration->status, ['expired', 'cancelled'])) {
                    $invoice->registration->update([
                        'status'         => \App\Enums\RegistrationStatus::Pending->value,
                        'payment_status' => 'unpaid',
                    ]);
                }
            }
        });

        // Invalidate polling cache
        \Illuminate\Support\Facades\Cache::forget("invoice.status.{$payment->invoice_id}");

        $payment->load('invoice.user', 'invoice.registration.event', 'bankAccount');
        $payment->invoice?->user?->notify(new PaymentRejectedNotification($payment));

        return redirect()->route('admin.payments.verify')
            ->with('success', 'Pembayaran ditolak, email notifikasi terkirim & peserta diberi 24 jam upload ulang.');
    }
}
