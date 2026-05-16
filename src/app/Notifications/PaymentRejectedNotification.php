<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Payment $payment) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $appName = config('app.name');
        $invoice = $this->payment->invoice;
        $reason  = $this->payment->rejection_reason ?? 'Tidak ada alasan spesifik.';

        return (new MailMessage)
            ->subject("⚠️ Bukti Transfer Perlu Diperbaiki · {$appName}")
            ->greeting("Halo {$notifiable->name}")
            ->line("Bukti transfer yang Anda upload **belum dapat diverifikasi**.")
            ->line("**Alasan dari admin:** _{$reason}_")
            ->line('Mohon upload ulang bukti transfer yang benar. Anda diberi **24 jam tambahan** untuk re-submit.')
            ->action('Upload Bukti Ulang', url(route('invoices.show', $invoice)))
            ->salutation("Salam,\nTim {$appName}");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'payment_rejected',
            'payment_id' => $this->payment->id,
            'reason'     => $this->payment->rejection_reason,
            'message'    => 'Bukti transfer ditolak: '.$this->payment->rejection_reason,
            'url'        => route('invoices.show', $this->payment->invoice),
        ];
    }
}
