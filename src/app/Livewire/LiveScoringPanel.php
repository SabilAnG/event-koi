<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Judge;
use App\Models\RegistrationItem;
use App\Models\Score;
use App\Models\ScoreCategory;
use App\Services\Scoring\ScoringService;
use Livewire\Attributes\On;
use Livewire\Component;

class LiveScoringPanel extends Component
{
    public int $eventId;
    public int $judgeId;
    public ?int $selectedItemId = null;

    public function mount(int $eventId): void
    {
        $this->eventId = $eventId;
        $this->judgeId = (int) Judge::where('user_id', auth()->id())->value('id');
    }

    public function getListeners(): array
    {
        return [
            "echo:event.{$this->eventId}.scoring,score.recorded" => 'onScoreRecorded',
        ];
    }

    #[On('score-saved')]
    public function refreshList(): void
    {
        // re-render
    }

    public function onScoreRecorded(array $payload): void
    {
        $this->dispatch('flash', message: 'Score baru masuk: '.$payload['score']);
    }

    public function save(int $itemId, int $categoryId, float $score, ?string $notes = null): void
    {
        $judge    = Judge::findOrFail($this->judgeId);
        $item     = RegistrationItem::findOrFail($itemId);
        $category = ScoreCategory::findOrFail($categoryId);

        app(ScoringService::class)->recordScore($judge, $item, $category, $score, $notes);
        app(ScoringService::class)->rebuildRankings(Event::findOrFail($this->eventId));

        $this->dispatch('score-saved');
    }

    public function render()
    {
        $items = RegistrationItem::query()
            ->whereHas('registration', fn ($q) => $q->where('event_id', $this->eventId)->where('status', 'approved'))
            ->with(['contestant', 'eventCategory', 'scores' => fn ($q) => $q->where('judge_id', $this->judgeId)])
            ->get();

        $categories = ScoreCategory::query()
            ->where(fn ($q) => $q->where('event_id', $this->eventId)->orWhereNull('event_id'))
            ->orderBy('sort_order')
            ->get();

        return view('livewire.live-scoring-panel', compact('items', 'categories'));
    }
}
