<?php

namespace App\Notifications;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Registration $registration) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $eventTitle = $this->registration->event?->title ?? 'Event Koi Show';
        $appName = config('app.name');
        $url = url(route('registrations.show', $this->registration));

        return (new MailMessage)
            ->subject("✅ Pendaftaran Disetujui · {$eventTitle}")
            ->greeting("Halo {$notifiable->name}!")
            ->line("Selamat! Pendaftaran Anda ke event **{$eventTitle}** sudah diverifikasi dan **DISETUJUI**.")
            ->line('📋 **Detail pendaftaran:**')
            ->line("· No. Invoice: `{$this->registration->invoice_number}`")
            ->line("· Total dibayar: Rp ".number_format($this->registration->total_amount, 0, ',', '.'))
            ->line("· Jumlah koi: ".$this->registration->items()->count())
            ->action('Lihat Tiket QR Saya', $url)
            ->line("Mohon **simpan tiket QR** Anda — akan discan saat check-in di hari event. 🎫")
            ->salutation("Sampai jumpa di event!\nTim {$appName}");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'             => 'registration_approved',
            'registration_id'  => $this->registration->id,
            'event_title'      => $this->registration->event?->title,
            'message'          => 'Pendaftaran disetujui untuk '.($this->registration->event?->title ?? 'event'),
            'url'              => route('registrations.show', $this->registration),
        ];
    }
}
