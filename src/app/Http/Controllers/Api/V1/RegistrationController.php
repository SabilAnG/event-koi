<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegistrationRequest;
use App\Http\Resources\RegistrationResource;
use App\Models\Event;
use App\Models\Registration;
use App\Services\Registration\RegistrationService;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function __construct(protected RegistrationService $service)
    {
    }

    public function index(Request $request)
    {
        return RegistrationResource::collection(
            $request->user()->registrations()->with('event', 'items.contestant')->latest()->paginate(15)
        );
    }

    public function store(StoreRegistrationRequest $request, Event $event)
    {
        abort_unless($event->isRegistrationOpen(), 422, 'Registration not open');
        $registration = $this->service->create($request->user(), $event, $request->validated('items'));
        $this->service->submit($registration);
        return new RegistrationResource($registration->load('items', 'invoice'));
    }

    public function show(Registration $registration)
    {
        $this->authorize('view', $registration);
        return new RegistrationResource($registration->load('items.contestant', 'invoice'));
    }
}
