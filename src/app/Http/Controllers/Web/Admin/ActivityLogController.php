<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $logName = $request->input('log');
        $causerId = $request->integer('causer_id');
        $event = $request->input('event');

        $activities = Activity::query()
            ->with(['causer', 'subject'])
            ->when($logName, fn ($q) => $q->where('log_name', $logName))
            ->when($causerId, fn ($q) => $q->where('causer_id', $causerId))
            ->when($event, fn ($q) => $q->where('event', $event))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $logNames = Activity::distinct('log_name')->pluck('log_name')->filter()->values();
        $eventTypes = Activity::distinct('event')->pluck('event')->filter()->values();

        return view('admin.activity-logs.index', compact('activities', 'logNames', 'eventTypes'));
    }
}
