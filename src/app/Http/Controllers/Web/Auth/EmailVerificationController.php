<?php

namespace App\Http\Controllers\Web\Auth;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Notifications\WelcomeNotification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()?->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }
        return view('auth.verify-email');
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('success', 'Email sudah diverifikasi sebelumnya.');
        }

        if ($request->user()->markEmailAsVerified()) {
            $request->user()->update(['status' => UserStatus::Active]);
            event(new Verified($request->user()));
            $request->user()->notify(new WelcomeNotification);
        }

        return redirect()->route('dashboard')->with('success', '🎉 Email berhasil diverifikasi. Selamat datang!');
    }

    public function resend(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', 'Tautan verifikasi baru sudah dikirim ke email Anda.');
    }
}
