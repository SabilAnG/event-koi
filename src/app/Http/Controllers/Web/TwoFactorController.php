<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\TwoFactorAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function __construct(protected TwoFactorAuthService $service) {}

    public function show(Request $request): View
    {
        $user = $request->user();
        $enabled = $this->service->isEnabled($user);
        return view('profile.two-factor', [
            'enabled' => $enabled,
            'recoveryCodes' => $enabled ? $this->service->getRecoveryCodes($user) : [],
        ]);
    }

    public function enable(Request $request): View
    {
        $user = $request->user();
        $secret = $this->service->generateSecret($user);
        return view('profile.two-factor-setup', [
            'secret'    => $secret,
            'qrCodeUrl' => $this->service->qrCodeUrl($user, $secret),
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'size:6']]);
        $user = $request->user();
        if (! $this->service->verify($user, $request->input('code'))) {
            return back()->withErrors(['code' => 'Kode tidak valid. Pastikan waktu HP Anda sinkron.']);
        }
        $codes = $this->service->confirm($user);
        return redirect()->route('profile.two-factor')
            ->with('success', '✅ 2FA aktif. Mohon simpan kode pemulihan Anda.')
            ->with('recovery_codes', $codes);
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'current_password']]);
        $this->service->disable($request->user());
        return back()->with('success', '2FA dinonaktifkan.');
    }
}
