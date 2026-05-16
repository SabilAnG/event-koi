<?php

namespace App\Events;

use App\Models\Score;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ScoreRecorded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Score $score,
        public int $eventId,
    ) {
    }

    public function broadcastOn(): array
    {
        return [new Channel('event.'.$this->eventId.'.scoring')];
    }

    public function broadcastAs(): string
    {
        return 'score.recorded';
    }

    public function broadcastWith(): array
    {
        return [
            'judge_id'             => $this->score->judge_id,
            'registration_item_id' => $this->score->registration_item_id,
            'score_category_id'    => $this->score->score_category_id,
            'score'                => (float) $this->score->score,
            'scored_at'            => optional($this->score->scored_at)->toIso8601String(),
        ];
    }
}
