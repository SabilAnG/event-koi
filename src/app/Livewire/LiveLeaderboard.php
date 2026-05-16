<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Ranking;
use Livewire\Attributes\Computed;
use Livewire\Component;

class LiveLeaderboard extends Component
{
    public int $eventId;

    public function mount(int $eventId): void
    {
        $this->eventId = $eventId;
    }

    public function getListeners(): array
    {
        return [
            "echo:event.{$this->eventId}.leaderboard,rankings.rebuilt" => '$refresh',
        ];
    }

    #[Computed]
    public function rankings()
    {
        return Ranking::with(['registrationItem.contestant', 'category'])
            ->where('event_id', $this->eventId)
            ->orderBy('event_category_id')
            ->orderBy('rank')
            ->get()
            ->groupBy('event_category_id');
    }

    public function render()
    {
        return view('livewire.live-leaderboard', [
            'event' => Event::find($this->eventId),
        ]);
    }
}
