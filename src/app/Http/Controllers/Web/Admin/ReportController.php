<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\InvoiceStatus;
use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\Registration;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $events = Event::withCount(['registrations'])->orderBy('start_date', 'desc')->take(20)->get();

        $monthly = Registration::query()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym')
            ->toArray();

        $regBreakdown = Registration::query()
            ->selectRaw('status, COUNT(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status')
            ->toArray();

        $revenueByMonth = Invoice::query()
            ->selectRaw("DATE_FORMAT(paid_at, '%Y-%m') as ym, SUM(total) as total")
            ->where('status', InvoiceStatus::Paid->value)
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym')
            ->toArray();

        return view('admin.reports.index', compact('events', 'monthly', 'regBreakdown', 'revenueByMonth'));
    }
}
