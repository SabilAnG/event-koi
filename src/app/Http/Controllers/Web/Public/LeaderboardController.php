<?php

namespace App\Http\Controllers\Web\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ranking;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function __invoke(string $slug): View
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $rankings = Ranking::with(['registrationItem.contestant', 'category'])
            ->where('event_id', $event->id)
            ->orderBy('event_category_id')
            ->orderBy('rank')
            ->get()
            ->groupBy('event_category_id');

        return view('events.leaderboard', compact('event', 'rankings'));
    }
}
