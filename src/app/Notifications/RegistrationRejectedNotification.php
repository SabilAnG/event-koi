<?php

namespace App\Notifications;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Registration $registration, public ?string $reason = null) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $eventTitle = $this->registration->event?->title ?? 'Event Koi Show';
        $appName = config('app.name');

        return (new MailMessage)
            ->subject("❌ Pendaftaran Ditolak · {$eventTitle}")
            ->greeting("Halo {$notifiable->name}")
            ->line("Mohon maaf, pendaftaran Anda ke event **{$eventTitle}** **TIDAK DAPAT DISETUJUI** oleh admin.")
            ->when($this->reason, fn ($mail) => $mail->line("**Alasan:** {$this->reason}"))
            ->line("Jika Anda merasa ini kesalahan atau ingin daftar ulang, silakan hubungi admin atau langsung daftar lagi via halaman event.")
            ->action('Lihat Detail', url(route('registrations.show', $this->registration)))
            ->salutation("Salam,\nTim {$appName}");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'             => 'registration_rejected',
            'registration_id'  => $this->registration->id,
            'event_title'      => $this->registration->event?->title,
            'message'          => 'Pendaftaran ditolak: '.($this->reason ?? 'tanpa alasan'),
            'url'              => route('registrations.show', $this->registration),
        ];
    }
}
