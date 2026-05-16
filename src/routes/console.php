<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('queue:prune-batches --hours=48')->daily();
Schedule::command('queue:prune-failed --hours=72')->daily();
Schedule::command('activitylog:clean')->daily();

// Auto-expire pendaftaran yang tidak bayar dalam 24 jam — cek tiap 5 menit
Schedule::command('registrations:expire-unpaid')
    ->everyFiveMinutes()
    ->withoutOverlapping();

// Backup database otomatis tiap hari jam 02:00, simpan 7 terakhir
Schedule::command('db:backup --keep=7')
    ->dailyAt('02:00')
    ->withoutOverlapping();

// Kirim reminder event H-3 setiap hari jam 09:00
Schedule::command('events:send-reminders --days=3')
    ->dailyAt('09:00')
    ->withoutOverlapping();

// Reminder H-1 jam 18:00
Schedule::command('events:send-reminders --days=1')
    ->dailyAt('18:00')
    ->withoutOverlapping();
