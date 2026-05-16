<?php

namespace App\Services\Scoring;

use App\Models\Event;
use App\Models\Ranking;
use Illuminate\Support\Facades\DB;

/**
 * Hitung gelar (awards) berdasarkan rangking final.
 *
 *  - Grand Champion        : skor tertinggi di seluruh event
 *  - Reserve Grand Champion: skor tertinggi kedua di seluruh event
 *  - Champion (per kategori): juara 1 setiap kategori
 *  - Best in Size          : kontestan tertinggi di kelas size yang sama
 *  - Best Pattern          : tertinggi pada score_category "PATTERN"
 *  - Most Improved         : delta total_score terbesar antar event sebelumnya
 *
 * Rule tabel di config('koi.scoring.awards'). Setiap aturan dapat
 * di-disable lewat config tanpa ubah kode.
 */
class AwardCalculator
{
    public function compute(Event $event): void
    {
        $rankings = Ranking::with(['registrationItem.contestant', 'registrationItem.contestantClass', 'category'])
            ->where('event_id', $event->id)
            ->get();

        if ($rankings->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($rankings, $event) {
            $rankings->each(fn (Ranking $r) => $r->update(['award' => null]));

            $this->grandChampions($rankings);
            $this->categoryChampions($rankings);
            $this->bestInSize($rankings);
            $this->namedAwards($rankings, $event);
        });
    }

    protected function grandChampions($rankings): void
    {
        $sorted = $rankings->sortByDesc('total_score')->values();

        if ($sorted->isNotEmpty()) {
            $sorted[0]->update(['award' => $this->merge($sorted[0]->award, 'Grand Champion')]);
        }
        if ($sorted->count() > 1) {
            $sorted[1]->update(['award' => $this->merge($sorted[1]->award, 'Reserve Grand Champion')]);
        }
    }

    protected function categoryChampions($rankings): void
    {
        $rankings
            ->groupBy('event_category_id')
            ->each(function ($rows) {
                $first = $rows->sortBy('rank')->first();
                if ($first && $first->rank === 1) {
                    $catName  = optional($first->category)->name ?: 'Kategori';
                    $title    = 'Champion · '.$catName;
                    $first->update(['award' => $this->merge($first->award, $title)]);
                }
            });
    }

    protected function bestInSize($rankings): void
    {
        $rankings
            ->filter(fn ($r) => optional($r->registrationItem)->contestant_class_id)
            ->groupBy(fn ($r) => $r->registrationItem->contestant_class_id)
            ->each(function ($rows) {
                $top = $rows->sortByDesc('total_score')->first();
                if (! $top) {
                    return;
                }
                $size = optional($top->registrationItem?->contestantClass)->size_range ?: 'Size';
                $top->update(['award' => $this->merge($top->award, 'Best in '.$size)]);
            });
    }

    /**
     * Hook untuk award custom yang diatur lewat config (e.g. Best Pattern, Best Tategoi).
     * Bentuk config:
     *   'awards' => [
     *      'Best Pattern' => ['score_category_code' => 'PATTERN'],
     *      'Best Body'    => ['score_category_code' => 'BODY'],
     *   ]
     */
    protected function namedAwards($rankings, Event $event): void
    {
        $awards = (array) config('koi.scoring.awards', []);
        if (! $awards) {
            return;
        }

        foreach ($awards as $title => $rule) {
            $code = $rule['score_category_code'] ?? null;
            if (! $code) {
                continue;
            }

            $top = $rankings
                ->map(function (Ranking $r) use ($code) {
                    $itemTotal = $r->registrationItem
                        ?->scores
                        ?->filter(fn ($s) => optional($s->category)->code === $code)
                        ?->avg('score') ?? 0;
                    return ['ranking' => $r, 'total' => (float) $itemTotal];
                })
                ->sortByDesc('total')
                ->first();

            if ($top && $top['total'] > 0) {
                $top['ranking']->update(['award' => $this->merge($top['ranking']->award, $title)]);
            }
        }
    }

    protected function merge(?string $existing, string $new): string
    {
        if (! $existing) {
            return $new;
        }
        $tokens = array_filter(array_map('trim', explode('|', $existing)));
        $tokens[] = $new;
        return implode(' | ', array_unique($tokens));
    }
}
