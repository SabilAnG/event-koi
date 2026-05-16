<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ranking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'contestants'   => $user->contestants()->count(),
            'registrations' => $user->registrations()->count(),
            'pending'       => $user->registrations()->where('status', 'pending')->count(),
            'approved'      => $user->registrations()->where('status', 'approved')->count(),
            'unpaid'        => $user->registrations()->where('payment_status', 'unpaid')->count(),
            'awards'        => Ranking::whereHas('registrationItem.registration', fn ($q) => $q->where('user_id', $user->id))
                                ->whereNotNull('award')->count(),
        ];

        $recentRegistrations = $user->registrations()
            ->with(['event.venue', 'invoice'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingEvents = Event::with('venue')
            ->whereIn('status', ['published', 'ongoing'])
            ->whereDate('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(3)
            ->get();

        $myRankings = Ranking::whereHas('registrationItem.registration', fn ($q) => $q->where('user_id', $user->id))
            ->with(['event', 'category', 'registrationItem.contestant'])
            ->latest()
            ->take(5)
            ->get();

        // Tiket aktif: pendaftaran approved untuk event yang belum lewat
        $activeTickets = $user->registrations()
            ->where('status', 'approved')
            ->where('payment_status', 'paid')
            ->whereHas('event', fn ($q) => $q->whereDate('end_date', '>=', now()))
            ->with(['event.venue', 'items.contestant'])
            ->get();

        return view('dashboard.index', compact('stats', 'recentRegistrations', 'upcomingEvents', 'myRankings', 'activeTickets'));
    }
}
