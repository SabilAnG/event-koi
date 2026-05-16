<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Event;
use App\Models\Registration;
use App\Services\Registration\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(protected RegistrationService $service)
    {
    }

    public function index(Request $request): View
    {
        $items = $request->user()->registrations()
            ->with(['event.venue', 'invoice'])
            ->latest()
            ->paginate(15);
        return view('registrations.index', ['registrations' => $items]);
    }

    public function create(Event $event): View
    {
        $this->authorize('create', Registration::class);
        $contestants = $event->isRegistrationOpen()
            ? auth()->user()->contestants()->get()
            : collect();
        $event->load('categories');
        return view('registrations.create', compact('event', 'contestants'));
    }

    public function store(StoreRegistrationRequest $request, Event $event): RedirectResponse
    {
        $this->authorize('create', Registration::class);
        abort_unless($event->isRegistrationOpen(), 422, 'Pendaftaran belum dibuka atau sudah ditutup.');

        // Anti-duplicate: user tidak boleh punya >1 registrasi aktif per event
        $existing = Registration::where('user_id', $request->user()->id)
            ->where('event_id', $event->id)
            ->whereNotIn('status', ['cancelled', 'rejected', 'expired'])
            ->first();
        if ($existing) {
            return redirect()->route('registrations.show', $existing)
                ->with('warning', 'Anda sudah mendaftar di event ini. Tidak bisa daftar 2x — hubungi admin jika ingin menambah koi.');
        }

        $registration = $this->service->create(
            $request->user(),
            $event,
            $request->validated('items')
        );

        $this->service->submit($registration);

        return redirect()->route('registrations.show', $registration)
            ->with('success', 'Pendaftaran berhasil. Silakan lakukan pembayaran.');
    }

    public function show(Registration $registration): View
    {
        $this->authorize('view', $registration);
        $registration->load(['items.contestant', 'items.eventCategory', 'invoice', 'event']);
        return view('registrations.show', compact('registration'));
    }
}
