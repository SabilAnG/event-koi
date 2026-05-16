<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailIndonesian extends BaseVerifyEmail implements ShouldQueue
{
    use Queueable;


    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $appName = config('app.name');

        return (new MailMessage)
            ->subject("Verifikasi Email Anda · {$appName}")
            ->greeting("Halo {$notifiable->name}!")
            ->line("Terima kasih telah mendaftar di **{$appName}**. Untuk mulai menggunakan akun Anda, mohon verifikasi alamat email dengan klik tombol di bawah ini.")
            ->action('Verifikasi Email Saya', $verificationUrl)
            ->line('Tautan ini akan kadaluarsa dalam **60 menit**. Jika tombol tidak berfungsi, salin & tempel URL berikut di browser:')
            ->line($verificationUrl)
            ->line('Jika Anda **tidak merasa mendaftar** di platform kami, abaikan email ini dan akun tidak akan diaktifkan.')
            ->salutation("Salam,\nTim {$appName}");
    }
}
