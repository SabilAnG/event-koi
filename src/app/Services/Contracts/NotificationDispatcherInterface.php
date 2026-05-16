<?php

namespace App\Services\Contracts;

use App\Enums\NotificationChannel;
use App\Models\User;

interface NotificationDispatcherInterface
{
    public function send(User $user, string $event, array $payload, array $channels = [NotificationChannel::Database]): void;
}
