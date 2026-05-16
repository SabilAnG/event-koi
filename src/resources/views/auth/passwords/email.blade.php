@extends('layouts.app')
@section('title', 'Lupa Password')

@section('content')
<div class="mx-auto max-w-md px-4 py-12">
    <div class="card p-6 sm:p-8">
        <div class="mx-auto h-14 w-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
        </div>
        <h1 class="text-2xl font-bold text-slate-800 mt-4 text-center">Lupa Password?</h1>
        <p class="text-sm text-slate-500 mt-2 text-center">Masukkan email Anda. Kami akan kirim tautan untuk reset password.</p>

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="label">Email</label>
                <input name="email" type="email" required value="{{ old('email') }}" class="input" placeholder="nama@email.com" autofocus>
                @error('email') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <button class="btn-primary w-full btn-lg">Kirim Tautan Reset</button>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-100 text-center text-sm">
            <a href="{{ route('login') }}" class="text-brand-600 hover:underline">← Kembali ke halaman login</a>
        </div>
    </div>
</div>
@endsection
