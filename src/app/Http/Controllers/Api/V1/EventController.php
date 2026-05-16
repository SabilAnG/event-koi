<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Repositories\Contracts\EventRepositoryInterface;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function __construct(protected EventRepositoryInterface $events)
    {
    }

    public function index(Request $request)
    {
        return EventResource::collection(
            $this->events->paginate(15, $request->only(['search', 'status', 'venue_id']))
        );
    }

    public function show(string $slug)
    {
        $event = $this->events->findBySlug($slug);
        abort_unless($event, 404);
        return new EventResource($event->load(['categories', 'schedules', 'sponsors', 'venue']));
    }
}
