<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\EventRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function __construct(protected EventRepositoryInterface $events)
    {
    }

    public function index(Request $request): View
    {
        $items = $this->events->paginate(12, $request->only(['search', 'status', 'venue_id']));
        return view('events.index', ['events' => $items]);
    }

    public function show(string $slug): View
    {
        $event = $this->events->findBySlug($slug);
        abort_unless($event, 404);
        $event->load(['categories', 'schedules', 'sponsors', 'venue']);
        return view('events.show', compact('event'));
    }
}
