<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordIndonesian extends BaseResetPassword implements ShouldQueue
{
    use Queueable;

    public function toMail($notifiable): MailMessage
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $appName = config('app.name');
        $expireMinutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject("Reset Password · {$appName}")
            ->greeting("Halo {$notifiable->name}!")
            ->line("Anda menerima email ini karena ada permintaan reset password untuk akun Anda di **{$appName}**.")
            ->action('Reset Password Saya', $resetUrl)
            ->line("Tautan reset password ini akan kadaluarsa dalam **{$expireMinutes} menit**.")
            ->line('Jika Anda **tidak meminta** reset password, abaikan email ini — password Anda tetap aman.')
            ->salutation("Salam,\nTim {$appName}");
    }
}
