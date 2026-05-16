<?php

namespace App\Services\Notification;

use App\Enums\NotificationChannel;
use App\Models\NotificationLog;
use App\Models\User;
use App\Services\Contracts\NotificationDispatcherInterface;
use Illuminate\Support\Facades\Mail;

class NotificationDispatcher implements NotificationDispatcherInterface
{
    public function send(User $user, string $event, array $payload, array $channels = [NotificationChannel::Database]): void
    {
        foreach ($channels as $channel) {
            $log = NotificationLog::create([
                'user_id' => $user->id,
                'channel' => $channel instanceof NotificationChannel ? $channel->value : (string) $channel,
                'event'   => $event,
                'status'  => 'queued',
                'payload' => $payload,
            ]);

            try {
                $this->dispatch($user, $channel, $event, $payload);
                $log->update(['status' => 'sent', 'sent_at' => now()]);
            } catch (\Throwable $e) {
                $log->update(['status' => 'failed', 'response' => $e->getMessage()]);
            }
        }
    }

    protected function dispatch(User $user, NotificationChannel|string $channel, string $event, array $payload): void
    {
        $channel = $channel instanceof NotificationChannel ? $channel : NotificationChannel::from($channel);

        match ($channel) {
            NotificationChannel::Email    => $this->sendEmail($user, $event, $payload),
            NotificationChannel::WhatsApp => $this->sendWhatsApp($user, $event, $payload),
            NotificationChannel::Database => null,
            default                       => null,
        };
    }

    protected function sendEmail(User $user, string $event, array $payload): void
    {
        Mail::raw(json_encode($payload), function ($message) use ($user, $event) {
            $message->to($user->email)->subject('[Koi Show] '.$event);
        });
    }

    protected function sendWhatsApp(User $user, string $event, array $payload): void
    {
        $url = (string) config('services.whatsapp.url');
        if (! $url || ! $user->phone) {
            return;
        }
        // Implementation: HTTP POST to gateway. Left as placeholder.
    }
}
