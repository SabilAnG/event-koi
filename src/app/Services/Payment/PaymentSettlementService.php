<?php

namespace App\Services\Payment;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Models\Invoice;
use App\Models\User;
use App\Notifications\PaymentVerifiedNotification;
use App\Notifications\RegistrationApprovedNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Satu sumber kebenaran untuk "menandai invoice lunas".
 * Dipakai oleh PaymentVerificationController (verifikasi bukti transfer)
 * DAN PaymentManagementController (tombol "Lunaskan" manual).
 * Memastikan kedua jalur konsisten: invoice paid + payment success +
 * registrasi auto-approved + cache invalidated + notifikasi terkirim.
 */
class PaymentSettlementService
{
    public function settle(Invoice $invoice, ?User $actor = null, ?string $adminNotes = null): void
    {
        DB::transaction(function () use ($invoice, $actor, $adminNotes) {
            // 1. Invoice → paid
            $invoice->update([
                'status'  => InvoiceStatus::Paid->value,
                'paid_at' => $invoice->paid_at ?? now(),
            ]);

            // 2. Payment pending/terakhir → success
            $payment = $invoice->payments()
                ->whereIn('status', [PaymentStatus::Pending->value])
                ->latest()
                ->first()
                ?? $invoice->payments()->latest()->first();

            if ($payment && ($payment->status?->value ?? $payment->status) !== PaymentStatus::Success->value) {
                $payment->update([
                    'status'      => PaymentStatus::Success,
                    'paid_at'     => now(),
                    'verified_by' => $actor?->id ?? $payment->verified_by,
                    'verified_at' => $payment->verified_at ?? now(),
                    'admin_notes' => $adminNotes ?? $payment->admin_notes,
                ]);
            }

            // 3. Registrasi → paid + auto-approve (kalau belum rejected/cancelled)
            if ($invoice->registration) {
                $reg = $invoice->registration;
                $currentStatus = $reg->status?->value ?? $reg->status;

                $updates = [
                    'payment_status' => 'paid',
                    'paid_amount'    => $invoice->total,
                ];

                if (in_array($currentStatus, ['pending', 'draft', 'expired'])) {
                    $updates['status']      = RegistrationStatus::Approved->value;
                    $updates['approved_at'] = now();
                    $updates['approved_by'] = $actor?->id;
                }

                $reg->update($updates);

                if (isset($updates['status'])) {
                    $reg->statusLogs()->create([
                        'from_status' => $currentStatus,
                        'to_status'   => RegistrationStatus::Approved->value,
                        'user_id'     => $actor?->id,
                        'note'        => 'Auto-approve setelah pembayaran lunas.',
                    ]);
                }
            }
        });

        // 4. Invalidate polling cache
        Cache::forget("invoice.status.{$invoice->id}");

        // 5. Notifikasi ke peserta
        $invoice->refresh()->load('user', 'registration.event', 'payments.bankAccount');
        $latestPayment = $invoice->payments()->latest()->first();

        if ($invoice->user && $latestPayment) {
            $invoice->user->notify(new PaymentVerifiedNotification($latestPayment));
        }
        if ($invoice->user && $invoice->registration
            && (($invoice->registration->status?->value ?? $invoice->registration->status) === 'approved')) {
            $invoice->user->notify(new RegistrationApprovedNotification($invoice->registration));
        }
    }
}
