<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $appName = config('app.name');
        $eventsUrl = url(route('events.index'));
        $contestantsUrl = url(route('contestants.index'));

        return (new MailMessage)
            ->subject("Selamat Datang di {$appName}! 🎉")
            ->greeting("Halo {$notifiable->name}!")
            ->line("Terima kasih sudah bergabung dengan **{$appName}** — platform event koi show terdepan di Indonesia. Akun Anda sudah aktif dan siap dipakai!")
            ->line('**🎯 Langkah selanjutnya:**')
            ->line('1. **Daftarkan koi Anda** — lengkapi profil koi dengan foto, breed, ukuran')
            ->line('2. **Jelajahi event mendatang** — pilih event yang sesuai dengan koi Anda')
            ->line('3. **Daftar & bayar** — submit registrasi, transfer manual, upload bukti')
            ->line('4. **Hadiri event** — bawa tiket QR, pantau leaderboard real-time')
            ->action('Jelajahi Event', $eventsUrl)
            ->line("**💡 Butuh bantuan?** Hubungi admin lewat email atau dashboard Anda.")
            ->salutation("Semoga koi Anda jadi Grand Champion! 🏆\n\nSalam,\nTim {$appName}");
    }
}
