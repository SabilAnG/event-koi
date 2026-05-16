<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Event $event, public int $daysBefore = 3) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $appName = config('app.name');
        $venue = $this->event->venue ? "{$this->event->venue->name}, {$this->event->venue->city}" : 'TBA';

        return (new MailMessage)
            ->subject("🐠 Reminder: {$this->event->title} dalam {$this->daysBefore} hari!")
            ->greeting("Halo {$notifiable->name}!")
            ->line("Event **{$this->event->title}** akan segera dimulai dalam **{$this->daysBefore} hari** lagi! 🎉")
            ->line('📅 **Detail event:**')
            ->line("· Tanggal: ".$this->event->start_date?->locale('id')->translatedFormat('l, d F Y H:i'))
            ->line("· Lokasi: {$venue}")
            ->action('Lihat Detail Event', url(route('events.show', $this->event->slug)))
            ->line('🎫 **Yang harus disiapkan:**')
            ->line('1. Tiket QR (cek di halaman Pendaftaran)')
            ->line('2. Koi Anda dalam kondisi prima')
            ->line('3. Datang lebih awal untuk check-in')
            ->salutation("Sampai jumpa!\nTim {$appName}");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'        => 'event_reminder',
            'event_id'    => $this->event->id,
            'event_title' => $this->event->title,
            'days_before' => $this->daysBefore,
            'message'     => "Event {$this->event->title} dalam {$this->daysBefore} hari",
            'url'         => route('events.show', $this->event->slug),
        ];
    }
}
