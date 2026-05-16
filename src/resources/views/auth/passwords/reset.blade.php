@extends('layouts.app')
@section('title', 'Reset Password')

@section('content')
<div class="mx-auto max-w-md px-4 py-12">
    <div class="card p-6 sm:p-8">
        <div class="mx-auto h-14 w-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <h1 class="text-2xl font-bold text-slate-800 mt-4 text-center">Buat Password Baru</h1>
        <p class="text-sm text-slate-500 mt-2 text-center">Masukkan password baru untuk akun <strong>{{ $email }}</strong></p>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label class="label">Password Baru <span class="text-rose-500">*</span></label>
                <input name="password" type="password" required class="input" placeholder="Min. 8 karakter" autofocus>
                @error('password') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Konfirmasi Password <span class="text-rose-500">*</span></label>
                <input name="password_confirmation" type="password" required class="input" placeholder="Ulangi password">
            </div>

            @error('email') <p class="error-text">{{ $message }}</p> @enderror
            @error('token')  <p class="error-text">{{ $message }}</p> @enderror

            <button class="btn-primary w-full btn-lg">Simpan Password Baru</button>
        </form>
    </div>
</div>
@endsection
