<?php

namespace App\Console\Commands;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Notifications\EventReminderNotification;
use Illuminate\Console\Command;

class SendEventReminders extends Command
{
    protected $signature = 'events:send-reminders
                            {--days=3 : Berapa hari sebelum event}
                            {--dry-run : Preview tanpa kirim}';

    protected $description = 'Kirim email reminder ke peserta yang sudah approved H-3 sebelum event';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $dryRun = (bool) $this->option('dry-run');
        $targetDate = now()->addDays($days)->startOfDay();

        $events = Event::query()
            ->whereIn('status', [EventStatus::Published->value, EventStatus::Ongoing->value])
            ->whereDate('start_date', $targetDate)
            ->with('venue')
            ->get();

        if ($events->isEmpty()) {
            $this->info("Tidak ada event yang mulai dalam {$days} hari.");
            return self::SUCCESS;
        }

        $totalSent = 0;
        foreach ($events as $event) {
            $participants = $event->registrations()
                ->where('status', 'approved')
                ->where('payment_status', 'paid')
                ->with('user')
                ->get()
                ->pluck('user')
                ->filter()
                ->unique('id');

            $this->info("📅 Event: {$event->title}");
            $this->line("   Tanggal: {$event->start_date?->format('d M Y')}");
            $this->line("   Peserta approved: {$participants->count()}");

            if ($dryRun) {
                continue;
            }

            foreach ($participants as $user) {
                $user->notify(new EventReminderNotification($event, $days));
                $totalSent++;
            }
        }

        $this->newLine();
        $this->info(($dryRun ? '[DRY RUN] ' : '').'✅ '.$totalSent.' reminder dikirim.');
        return self::SUCCESS;
    }
}
