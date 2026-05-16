<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\VerifyEmailIndonesian;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class MailTest extends Command
{
    protected $signature = 'mail:test
                            {email : Alamat email tujuan untuk testing}
                            {--type=plain : Tipe email (plain|verify)}';

    protected $description = 'Kirim email test untuk memverifikasi konfigurasi SMTP/Mailtrap';

    public function handle(): int
    {
        $email = $this->argument('email');
        $type  = $this->option('type');

        $this->newLine();
        $this->info('📧 Mengirim email test...');
        $this->line('  Mailer:  '.config('mail.default'));
        $this->line('  Host:    '.config('mail.mailers.smtp.host').':'.config('mail.mailers.smtp.port'));
        $this->line('  From:    '.config('mail.from.address').' ('.config('mail.from.name').')');
        $this->line('  To:      '.$email);
        $this->line('  Type:    '.$type);
        $this->newLine();

        try {
            if ($type === 'verify') {
                $user = User::firstOrCreate(
                    ['email' => $email],
                    ['name' => 'Email Test User', 'password' => 'test12345']
                );
                $user->notify(new VerifyEmailIndonesian);
                $this->info('✅ Email verifikasi terkirim (queued).');
                $this->warn('   Pastikan queue worker jalan: docker compose logs -f queue');
            } else {
                Mail::raw("Halo!\n\nIni email test dari ".config('app.name').".\n\nKalau Anda menerima email ini, berarti konfigurasi SMTP/Mailtrap berhasil! 🎉\n\nWaktu: ".now()->toDateTimeString(), function ($m) use ($email) {
                    $m->to($email)->subject('Test Email · '.config('app.name'));
                });
                $this->info('✅ Email plain terkirim langsung.');
            }
            $this->newLine();
            $this->line('💡 Cek di Mailtrap inbox: https://mailtrap.io/inboxes');
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('❌ Gagal kirim email: '.$e->getMessage());
            $this->newLine();
            $this->line('Kemungkinan penyebab:');
            $this->line('  · MAIL_USERNAME atau MAIL_PASSWORD salah');
            $this->line('  · MAIL_HOST atau MAIL_PORT salah');
            $this->line('  · MAIL_ENCRYPTION tidak cocok (tls/null)');
            return self::FAILURE;
        }
    }
}
