@extends('layouts.app')
@section('title', 'Setup 2FA')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-8 space-y-5">
    <a href="{{ route('profile.two-factor') }}" class="text-sm text-brand-600 hover:underline">← Kembali</a>

    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-800">Setup Two-Factor Authentication</h1>
        <p class="text-sm text-slate-500 mt-1">Scan QR atau masukkan secret key manual</p>
    </div>

    <div class="card p-5 sm:p-6">
        <h3 class="font-semibold text-slate-800">Langkah 1: Scan QR Code</h3>
        <p class="text-sm text-slate-500 mt-1">Buka aplikasi authenticator → tambah akun → scan QR di bawah:</p>

        <div class="mt-4 flex justify-center">
            <div class="bg-white border border-slate-200 rounded-xl p-4 inline-block">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qrCodeUrl) }}" alt="QR Code 2FA" class="h-48 w-48">
            </div>
        </div>

        <details class="mt-5 pt-5 border-t border-slate-100">
            <summary class="cursor-pointer text-sm text-slate-600">Tidak bisa scan? Masukkan secret key manual</summary>
            <div class="mt-3 bg-slate-50 border border-slate-200 rounded-lg p-3 font-mono text-sm break-all">
                {{ $secret }}
            </div>
        </details>

        <h3 class="font-semibold text-slate-800 mt-6">Langkah 2: Masukkan Kode 6-Digit</h3>
        <p class="text-sm text-slate-500 mt-1">Buka aplikasi → akun {{ config('app.name') }} → masukkan kode yang muncul:</p>

        <form method="POST" action="{{ route('profile.two-factor.confirm') }}" class="mt-4">
            @csrf
            <input type="text" name="code" required maxlength="6" pattern="[0-9]{6}" inputmode="numeric"
                   placeholder="123456" autofocus
                   class="input text-center text-2xl tracking-[0.5em] font-mono py-3">
            @error('code') <p class="error-text">{{ $message }}</p> @enderror

            <button class="btn-primary w-full btn-lg mt-4">Konfirmasi & Aktifkan 2FA</button>
        </form>
    </div>
</div>
@endsection
