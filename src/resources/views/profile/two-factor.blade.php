@extends('layouts.app')
@section('title', 'Two-Factor Authentication')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 space-y-5">
    <a href="{{ route('profile.show') }}" class="text-sm text-brand-600 hover:underline">← Kembali ke Profil</a>

    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-800">Two-Factor Authentication (2FA)</h1>
        <p class="text-sm text-slate-500 mt-1">Tingkatkan keamanan akun dengan kode dari aplikasi authenticator</p>
    </div>

    @if (session('recovery_codes'))
        <div class="card p-5 sm:p-6 bg-amber-50 border-amber-200">
            <p class="font-semibold text-amber-800">🔑 Kode Pemulihan Anda</p>
            <p class="text-sm text-amber-700 mt-1">Simpan kode-kode ini di tempat aman! Pakai jika HP Anda hilang.</p>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-2 font-mono text-sm">
                @foreach (session('recovery_codes') as $code)
                    <div class="bg-white border border-amber-200 rounded px-3 py-2 text-center">{{ $code }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($enabled)
        <div class="card p-5 sm:p-6 bg-emerald-50 border-emerald-200">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div class="flex-1">
                    <p class="font-semibold text-emerald-800">2FA Aktif</p>
                    <p class="text-sm text-emerald-700 mt-1">Akun Anda terlindungi 2FA. Setiap login butuh kode 6-digit dari authenticator.</p>
                </div>
            </div>

            @if (!empty($recoveryCodes))
                <details class="mt-5 pt-5 border-t border-emerald-200">
                    <summary class="cursor-pointer text-sm font-medium text-emerald-800">🔑 Lihat kode pemulihan ({{ count($recoveryCodes) }} tersisa)</summary>
                    <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-2 font-mono text-sm">
                        @foreach ($recoveryCodes as $code)
                            <div class="bg-white border border-emerald-200 rounded px-3 py-2 text-center">{{ $code }}</div>
                        @endforeach
                    </div>
                </details>
            @endif

            <form method="POST" action="{{ route('profile.two-factor.disable') }}" class="mt-5 pt-5 border-t border-emerald-200 flex items-end gap-2" onsubmit="return confirm('Yakin nonaktifkan 2FA? Akun Anda akan kurang aman.')">
                @csrf @method('DELETE')
                <div class="flex-1">
                    <label class="label">Konfirmasi password untuk nonaktifkan</label>
                    <input type="password" name="password" required class="input">
                    @error('password') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <button class="btn-sm rounded-lg px-4 py-2 bg-rose-600 text-white hover:bg-rose-700">Nonaktifkan 2FA</button>
            </form>
        </div>
    @else
        <div class="card p-5 sm:p-6">
            <p class="text-sm text-slate-600">2FA <strong>belum aktif</strong>. Kami sangat menyarankan mengaktifkan ini terutama untuk akun admin.</p>

            <h3 class="font-semibold text-slate-800 mt-5">Cara Setup:</h3>
            <ol class="mt-2 space-y-1 text-sm text-slate-600 list-decimal list-inside">
                <li>Install aplikasi authenticator di HP: <strong>Google Authenticator</strong>, <strong>Authy</strong>, atau <strong>Microsoft Authenticator</strong></li>
                <li>Klik tombol di bawah untuk scan QR code</li>
                <li>Masukkan kode 6-digit dari aplikasi untuk konfirmasi</li>
                <li>Simpan kode pemulihan yang muncul setelahnya</li>
            </ol>

            <form method="POST" action="{{ route('profile.two-factor.enable') }}" class="mt-5">
                @csrf
                <button class="btn-primary">🔐 Aktifkan 2FA Sekarang</button>
            </form>
        </div>
    @endif
</div>
@endsection
