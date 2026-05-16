<?php

namespace App\Services\League;

use App\Models\LeaguePoint;
use App\Models\LeagueRanking;
use App\Models\LeagueSeason;
use Illuminate\Support\Facades\DB;

class LeagueService
{
    /**
     * Convert event ranking into league points for a season.
     */
    public function awardPointsForEvent(LeagueSeason $season, int $eventId, array $pointsTable = [1 => 25, 2 => 18, 3 => 15]): void
    {
        DB::transaction(function () use ($season, $eventId, $pointsTable) {
            $rankings = \App\Models\Ranking::where('event_id', $eventId)->get();
            foreach ($rankings as $r) {
                $points = $pointsTable[$r->rank] ?? max(0, 10 - (int) $r->rank);
                LeaguePoint::updateOrCreate(
                    [
                        'league_season_id'     => $season->id,
                        'event_id'             => $eventId,
                        'registration_item_id' => $r->registration_item_id,
                    ],
                    [
                        'contestant_id' => $r->registrationItem?->contestant_id,
                        'points'        => $points,
                        'rank'          => $r->rank,
                        'award'         => $r->award,
                    ]
                );
            }

            $this->rebuildRankings($season);
        });
    }

    public function rebuildRankings(LeagueSeason $season): void
    {
        $points = LeaguePoint::where('league_season_id', $season->id)
            ->selectRaw('contestant_id, SUM(points) as total_points')
            ->groupBy('contestant_id')
            ->orderByDesc('total_points')
            ->get();

        $rank = 1;
        foreach ($points as $row) {
            LeagueRanking::updateOrCreate(
                [
                    'league_season_id' => $season->id,
                    'contestant_id'    => $row->contestant_id,
                ],
                [
                    'total_points' => $row->total_points,
                    'rank'         => $rank++,
                ]
            );
        }
    }
}
