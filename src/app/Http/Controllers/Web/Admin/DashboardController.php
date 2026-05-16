<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\EventStatus;
use App\Enums\InvoiceStatus;
use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Contestant;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\Judge;
use App\Models\Registration;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'events_total'       => Event::count(),
            'events_published'   => Event::where('status', EventStatus::Published)->count(),
            'events_upcoming'    => Event::whereDate('start_date', '>=', now())->count(),
            'registrations'      => Registration::count(),
            'registrations_pending' => Registration::where('status', RegistrationStatus::Pending->value)->count(),
            'contestants'        => Contestant::count(),
            'users'              => User::count(),
            'judges'             => Judge::count(),
            'revenue_paid'       => (float) Invoice::where('status', InvoiceStatus::Paid->value)->sum('total'),
            'revenue_pending'    => (float) Invoice::where('status', InvoiceStatus::Unpaid->value)->sum('total'),
        ];

        $recentEvents = Event::with('venue')->latest()->take(5)->get();
        $recentRegistrations = Registration::with(['event', 'user'])->latest()->take(8)->get();
        $upcomingEvents = Event::whereDate('start_date', '>=', now())->orderBy('start_date')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentEvents', 'recentRegistrations', 'upcomingEvents'));
    }
}
