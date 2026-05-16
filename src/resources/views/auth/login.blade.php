@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 lg:py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        {{-- Left: marketing --}}
        <div class="hidden lg:block">
            <div class="card relative overflow-hidden p-10 bg-gradient-to-br from-slate-900 via-slate-800 to-brand-900 text-white">
                <div class="absolute inset-0 opacity-30 pointer-events-none" style="background-image: radial-gradient(circle at 80% 20%, #fa5252 0%, transparent 50%);"></div>
                <div class="relative">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl gradient-brand font-bold text-xl shadow-lg">K</span>
                    <h2 class="text-2xl font-bold mt-6">Selamat datang kembali!</h2>
                    <p class="mt-3 text-slate-300">Login untuk akses dashboard, kelola koi, daftar event, dan pantau hasil penjurian.</p>
                    <ul class="mt-8 space-y-3 text-sm">
                        <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Akses semua event eksklusif</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Live leaderboard realtime</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Tiket QR & sertifikat digital</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Right: form --}}
        <div class="card p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-800">Masuk ke Akun Anda</h1>
            <p class="text-sm text-slate-500 mt-1">Belum punya akun? <a href="{{ route('register') }}" class="text-brand-600 font-medium hover:underline">Daftar gratis</a></p>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="label">Email</label>
                    <input name="email" type="email" required value="{{ old('email') }}" class="input" placeholder="nama@email.com" autofocus>
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Password</label>
                    <input name="password" type="password" required class="input" placeholder="••••••••">
                </div>
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500/30"> Ingat saya
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm text-brand-600 hover:underline">Lupa password?</a>
                </div>
                <button class="btn-primary w-full btn-lg">Masuk</button>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100 text-xs text-slate-500">
                <p class="font-semibold text-slate-700 mb-2">💡 Akun Demo (password: <code class="kbd">password</code>)</p>
                <ul class="space-y-1">
                    <li>👨‍💼 <code class="kbd">admin@koishow.local</code> — Super Admin</li>
                    <li>🎯 <code class="kbd">eo@koishow.local</code> — Event Organizer</li>
                    <li>⚖️ <code class="kbd">judge@koishow.local</code> — Juri</li>
                    <li>🐟 <code class="kbd">peserta@koishow.local</code> — Peserta</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
