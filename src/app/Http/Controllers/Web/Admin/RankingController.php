<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ranking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RankingController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::orderBy('start_date', 'desc')->take(50)->get();
        $eventId = $request->integer('event_id') ?: $events->first()?->id;
        $rankings = collect();

        if ($eventId) {
            $rankings = Ranking::where('event_id', $eventId)
                ->with(['category', 'registrationItem.contestant', 'registrationItem.registration.user'])
                ->orderBy('rank')
                ->get();
        }

        return view('admin.rankings.index', compact('events', 'eventId', 'rankings'));
    }
}
