<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentVerifiedNotification extends Notification implements ShouldQueue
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
        $eventTitle = $invoice?->registration?->event?->title ?? 'event';

        return (new MailMessage)
            ->subject("💚 Pembayaran Terverifikasi · {$appName}")
            ->greeting("Halo {$notifiable->name}!")
            ->line("Pembayaran Anda untuk pendaftaran **{$eventTitle}** telah **TERVERIFIKASI** oleh admin. 🎉")
            ->line('💳 **Detail pembayaran:**')
            ->line("· Invoice: `{$invoice->number}`")
            ->line("· Nominal: Rp ".number_format($this->payment->amount, 0, ',', '.'))
            ->line("· Bank tujuan: ".($this->payment->bankAccount?->bank_name ?? '—'))
            ->line("· Verifikasi pada: ".$this->payment->verified_at?->locale('id')->translatedFormat('d M Y H:i'))
            ->action('Lihat Invoice', url(route('invoices.show', $invoice)))
            ->line("Pendaftaran Anda sekarang **lunas**. Admin akan segera memproses approval pendaftaran event.")
            ->salutation("Salam,\nTim {$appName}");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'payment_verified',
            'payment_id' => $this->payment->id,
            'amount'     => $this->payment->amount,
            'message'    => 'Pembayaran Rp '.number_format($this->payment->amount, 0, ',', '.').' diverifikasi',
            'url'        => route('invoices.show', $this->payment->invoice),
        ];
    }
}
