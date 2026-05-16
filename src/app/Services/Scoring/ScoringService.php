<?php

namespace App\Services\Scoring;

use App\Events\RankingsRebuilt;
use App\Events\ScoreRecorded;
use App\Models\Event;
use App\Models\Judge;
use App\Models\Ranking;
use App\Models\RegistrationItem;
use App\Models\Score;
use App\Models\ScoreCategory;
use App\Models\ScoreLog;
use Illuminate\Support\Facades\DB;

class ScoringService
{
    /**
     * Save or update a judge score for a particular item & category.
     */
    public function recordScore(Judge $judge, RegistrationItem $item, ScoreCategory $category, float $score, ?string $notes = null): Score
    {
        $result = DB::transaction(function () use ($judge, $item, $category, $score, $notes) {
            $existing = Score::where('judge_id', $judge->id)
                ->where('registration_item_id', $item->id)
                ->where('score_category_id', $category->id)
                ->first();

            $action = $existing ? 'update' : 'create';
            $old    = $existing?->score;

            $record = Score::updateOrCreate(
                [
                    'judge_id'             => $judge->id,
                    'registration_item_id' => $item->id,
                    'score_category_id'    => $category->id,
                ],
                [
                    'score'     => $score,
                    'notes'     => $notes,
                    'scored_at' => now(),
                ]
            );

            ScoreLog::create([
                'score_id'             => $record->id,
                'judge_id'             => $judge->id,
                'registration_item_id' => $item->id,
                'old_score'            => $old,
                'new_score'            => $score,
                'action'               => $action,
            ]);

            return $record;
        });

        $eventId = (int) $item->registration?->event_id;
        if ($eventId) {
            event(new ScoreRecorded($result, $eventId));
        }

        return $result;
    }

    /**
     * Compute weighted total for a single registration item.
     */
    public function computeTotalForItem(RegistrationItem $item): float
    {
        $rows = Score::query()
            ->selectRaw('AVG(scores.score) as avg_score, MAX(sc.weight) as weight')
            ->leftJoin('score_categories as sc', 'sc.id', '=', 'scores.score_category_id')
            ->where('registration_item_id', $item->id)
            ->groupBy('score_category_id')
            ->get();

        $total = 0.0;
        foreach ($rows as $row) {
            $total += ((float) $row->avg_score) * ((float) ($row->weight ?? 1));
        }

        return round($total, 2);
    }

    /**
     * Recalculate rankings for an entire event, per-category.
     */
    public function rebuildRankings(Event $event): void
    {
        $items = RegistrationItem::query()
            ->whereHas('registration', fn ($q) => $q->where('event_id', $event->id))
            ->with('eventCategory')
            ->get();

        $totals = $items->map(fn ($item) => [
            'item'    => $item,
            'total'   => $this->computeTotalForItem($item),
        ])->groupBy(fn ($row) => $row['item']->event_category_id);

        DB::transaction(function () use ($totals, $event) {
            foreach ($totals as $categoryId => $rows) {
                $sorted = $rows->sortByDesc('total')->values();
                foreach ($sorted as $index => $row) {
                    Ranking::updateOrCreate(
                        ['registration_item_id' => $row['item']->id],
                        [
                            'event_id'          => $event->id,
                            'event_category_id' => $categoryId,
                            'total_score'       => $row['total'],
                            'rank'              => $index + 1,
                        ]
                    );
                }
            }
        });

        app(AwardCalculator::class)->compute($event);

        event(new RankingsRebuilt($event->id, [
            'event_id'   => $event->id,
            'rebuilt_at' => now()->toIso8601String(),
        ]));
    }
}
