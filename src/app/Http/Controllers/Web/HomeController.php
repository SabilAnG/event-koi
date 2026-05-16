<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contestant;
use App\Models\Event;
use App\Models\League;
use App\Models\Registration;
use App\Repositories\Contracts\EventRepositoryInterface;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(EventRepositoryInterface $events): View
    {
        $upcoming = $events->upcoming(6)->load('venue');
        $featured = Event::with('venue')
            ->where('is_featured', true)
            ->whereIn('status', ['published', 'ongoing'])
            ->orderBy('start_date')
            ->take(3)
            ->get();
        $ongoing = Event::with('venue')->where('status', 'ongoing')->take(3)->get();
        $leagues = League::where('is_active', true)->take(3)->get();

        $stats = [
            'events'       => Event::count(),
            'contestants'  => Contestant::count(),
            'registrations'=> Registration::count(),
        ];

        return view('home', compact('upcoming', 'featured', 'ongoing', 'leagues', 'stats'));
    }
}
