<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Notifications\RegistrationApprovedNotification;
use App\Notifications\RegistrationRejectedNotification;
use App\Services\Registration\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationApprovalController extends Controller
{
    public function __construct(protected RegistrationService $service)
    {
    }

    public function index(Request $request): View
    {
        $items = Registration::with(['event', 'user', 'items'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('admin.registrations.index', ['registrations' => $items]);
    }

    public function approve(Request $request, Registration $registration): RedirectResponse
    {
        $this->service->approve($registration, $request->user());
        $registration->load('event', 'user');
        $registration->user?->notify(new RegistrationApprovedNotification($registration));
        return back()->with('success', 'Pendaftaran disetujui & email notifikasi terkirim ke peserta.');
    }

    public function reject(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate(['note' => ['nullable', 'string', 'max:500']]);
        $this->service->reject($registration, $request->user(), $data['note'] ?? null);
        $registration->load('event', 'user');
        $registration->user?->notify(new RegistrationRejectedNotification($registration, $data['note'] ?? null));
        return back()->with('success', 'Pendaftaran ditolak & email notifikasi terkirim ke peserta.');
    }

    public function bulkApprove(Request $request): RedirectResponse
    {
        $ids = (array) $request->input('ids', []);
        $count = 0;
        foreach ($ids as $id) {
            $reg = Registration::with('user', 'event')->where('status', 'pending')->find($id);
            if ($reg) {
                $this->service->approve($reg, $request->user());
                $reg->user?->notify(new RegistrationApprovedNotification($reg));
                $count++;
            }
        }
        return back()->with('success', "{$count} pendaftaran disetujui & email notifikasi terkirim.");
    }
}
