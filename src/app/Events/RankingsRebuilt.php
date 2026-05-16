<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RankingsRebuilt implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public int $eventId, public array $payload)
    {
    }

    public function broadcastOn(): array
    {
        return [new Channel('event.'.$this->eventId.'.leaderboard')];
    }

    public function broadcastAs(): string
    {
        return 'rankings.rebuilt';
    }

    public function broadcastWith(): array
    {
        return $this->payload;
    }
}
