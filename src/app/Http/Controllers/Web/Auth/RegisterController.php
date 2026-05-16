<?php

namespace App\Http\Controllers\Web\Auth;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        // Honeypot: bot biasanya isi semua field
        if (! empty($request->input('website'))) {
            abort(422, 'Spam terdeteksi.');
        }

        // Honeypot waktu: form harus diisi minimal 2 detik
        $loadedAt = (int) $request->input('_loaded_at', 0);
        if ($loadedAt > 0 && (now()->timestamp - $loadedAt) < 2) {
            abort(422, 'Submission terlalu cepat.');
        }

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email:rfc,dns', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:32'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms'    => ['accepted'],
        ], [
            'email.email'    => 'Format email tidak valid atau domain tidak dapat dihubungi.',
            'email.unique'   => 'Email ini sudah terdaftar. Silakan masuk.',
            'terms.accepted' => 'Anda harus menyetujui syarat & ketentuan.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'] ?? null,
            'password' => $data['password'],
            'status'   => UserStatus::Pending,
        ]);

        $user->assignRole(RoleName::Participant->value);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('verification.notice')
            ->with('success', 'Akun berhasil dibuat. Mohon cek email Anda untuk verifikasi.');
    }
}
