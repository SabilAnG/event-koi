<?php

namespace App\Http\Controllers\Web\Payment;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ManualTransferController extends Controller
{
    public function store(Request $request, Invoice $invoice): RedirectResponse
    {
        $this->authorize('view', $invoice);

        $invStatus = $invoice->status?->value ?? $invoice->status;
        if ($invStatus === 'paid') {
            return back()->with('error', 'Invoice ini sudah lunas.');
        }
        if ($invStatus === 'expired') {
            return back()->with('error', 'Invoice sudah kadaluarsa. Silakan daftar ulang.');
        }

        // Anti-spam: hanya boleh 1 pending payment per invoice.
        // User harus batalkan yang lama dulu jika ingin upload ulang.
        if ($invoice->payments()->where('status', 'pending')->exists()) {
            return back()->with('error', 'Anda sudah memiliki bukti transfer yang sedang diverifikasi. Batalkan dulu yang lama jika ingin upload ulang.');
        }

        $data = $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'sender_name'     => 'required|string|max:120',
            'sender_bank'     => 'required|string|max:80',
            'sender_account'  => 'nullable|string|max:80',
            'amount'          => 'required|numeric|min:1',
            'transferred_at'  => 'required|date|before_or_equal:now',
            'user_notes'      => 'nullable|string|max:500',
            'proof'           => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $path = app(\App\Services\ImageOptimizer::class)
            ->store($request->file('proof'), 'payment-proofs', 1600, 78);

        $method = PaymentMethod::where('type', 'manual')->orderBy('sort_order')->first()
            ?? PaymentMethod::firstOrCreate(
                ['code' => 'bank_transfer'],
                ['name' => 'Transfer Bank', 'provider' => 'manual', 'type' => 'manual', 'is_active' => true]
            );

        Payment::create([
            'invoice_id'        => $invoice->id,
            'payment_method_id' => $method->id,
            'bank_account_id'   => $data['bank_account_id'],
            'amount'            => $data['amount'],
            'currency'          => $invoice->currency ?: 'IDR',
            'status'            => PaymentStatus::Pending,
            'proof_path'        => $path,
            'sender_name'       => $data['sender_name'],
            'sender_bank'       => $data['sender_bank'],
            'sender_account'    => $data['sender_account'] ?? null,
            'transferred_at'    => $data['transferred_at'],
            'user_notes'        => $data['user_notes'] ?? null,
            'reference'         => 'MT-'.now()->format('YmdHis').'-'.$invoice->id,
        ]);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Bukti transfer berhasil dikirim. Mohon menunggu verifikasi admin (1×24 jam).');
    }

    public function destroy(Invoice $invoice, Payment $payment): RedirectResponse
    {
        $this->authorize('view', $invoice);
        abort_unless($payment->invoice_id === $invoice->id, 404);
        abort_unless($payment->status === PaymentStatus::Pending, 422, 'Tidak bisa membatalkan pembayaran yang sudah diverifikasi.');

        if ($payment->proof_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($payment->proof_path);
        }
        $payment->delete();

        return back()->with('success', 'Bukti transfer dibatalkan. Anda bisa upload ulang.');
    }
}
