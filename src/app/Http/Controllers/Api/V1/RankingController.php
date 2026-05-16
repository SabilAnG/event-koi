<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ranking;

class RankingController extends Controller
{
    public function index(string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        return Ranking::with(['registrationItem.contestant', 'category'])
            ->where('event_id', $event->id)
            ->orderBy('event_category_id')
            ->orderBy('rank')
            ->get();
    }
}
