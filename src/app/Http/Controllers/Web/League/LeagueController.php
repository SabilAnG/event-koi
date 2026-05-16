<?php

namespace App\Http\Controllers\Web\League;

use App\Http\Controllers\Controller;
use App\Models\League;
use App\Models\LeagueRanking;
use App\Models\LeagueSeason;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeagueController extends Controller
{
    public function index(Request $request): View
    {
        $scope    = $request->string('scope')->toString() ?: null;
        $leagues  = League::query()
            ->withoutGlobalScopes()
            ->where('is_active', true)
            ->when($scope, fn ($q) => $q->where('scope', $scope))
            ->with(['seasons' => fn ($q) => $q->latest('starts_on')->limit(1)])
            ->orderBy('name')
            ->get();

        return view('leagues.index', compact('leagues', 'scope'));
    }

    public function show(League $league, Request $request): View
    {
        $league->load(['seasons' => fn ($q) => $q->orderByDesc('starts_on')]);

        $seasonId = (int) $request->query('season', $league->seasons->first()?->id ?? 0);
        $season   = $league->seasons->firstWhere('id', $seasonId);

        $rankings = $season
            ? LeagueRanking::query()
                ->where('league_season_id', $season->id)
                ->with('contestant.owner')
                ->orderBy('rank')
                ->paginate(50)
                ->withQueryString()
            : null;

        $topEvents = $season
            ? \App\Models\LeaguePoint::query()
                ->where('league_season_id', $season->id)
                ->with('event')
                ->get()
                ->groupBy('event_id')
                ->map(fn ($rows) => [
                    'event'  => $rows->first()->event,
                    'points' => $rows->sum('points'),
                    'items'  => $rows->count(),
                ])
                ->sortByDesc('points')
                ->take(5)
            : collect();

        return view('leagues.show', compact('league', 'season', 'rankings', 'topEvents'));
    }
}
