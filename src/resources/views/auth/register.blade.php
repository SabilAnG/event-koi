@extends('layouts.app')
@section('title', 'Daftar Akun Baru')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 lg:py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div class="hidden lg:block">
            <div class="card relative overflow-hidden p-10 bg-gradient-to-br from-slate-900 via-slate-800 to-brand-900 text-white">
                <div class="absolute inset-0 opacity-30 pointer-events-none" style="background-image: radial-gradient(circle at 80% 20%, #fa5252 0%, transparent 50%);"></div>
                <div class="relative">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl gradient-brand font-bold text-xl shadow-lg">K</span>
                    <h2 class="text-2xl font-bold mt-6">Bergabung dengan komunitas Koi terbesar</h2>
                    <p class="mt-3 text-slate-300">Buat akun gratis untuk mulai mendaftarkan koi Anda ke event-event berkelas nasional.</p>
                    <ul class="mt-8 space-y-3 text-sm">
                        <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Akses ke 100+ event tiap tahun</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Profil koi tersinkron multi-event</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Riwayat prestasi & ranking liga</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Networking dengan breeder & kolektor</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-800">Buat Akun Gratis</h1>
            <p class="text-sm text-slate-500 mt-1">Sudah punya akun? <a href="{{ route('login') }}" class="text-brand-600 font-medium hover:underline">Masuk di sini</a></p>

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                @csrf
                {{-- Honeypot: hidden from real users via CSS, bots fill it --}}
                <div style="position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
                    <label>Website (jangan diisi)</label>
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <input type="hidden" name="_loaded_at" value="{{ now()->timestamp }}">

                <div>
                    <label class="label">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input name="name" required value="{{ old('name') }}" class="input" placeholder="Nama lengkap Anda" autofocus>
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Email <span class="text-rose-500">*</span></label>
                    <input name="email" type="email" required value="{{ old('email') }}" class="input" placeholder="nama@email.com">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">No. WhatsApp</label>
                    <input name="phone" value="{{ old('phone') }}" class="input" placeholder="+62 812-xxxx-xxxx">
                    <p class="help-text">Untuk notifikasi penting via WhatsApp</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label">Password <span class="text-rose-500">*</span></label>
                        <input name="password" type="password" required class="input" placeholder="Min. 8 karakter">
                    </div>
                    <div>
                        <label class="label">Konfirmasi Password <span class="text-rose-500">*</span></label>
                        <input name="password_confirmation" type="password" required class="input" placeholder="Ulangi password">
                    </div>
                </div>

                <label class="flex items-start gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="terms" value="1" required class="mt-0.5 rounded border-slate-300 text-brand-600 focus:ring-brand-500/30">
                    <span>Saya menyetujui <a href="#" class="text-brand-600 hover:underline">syarat & ketentuan</a> serta <a href="#" class="text-brand-600 hover:underline">kebijakan privasi</a>.</span>
                </label>
                @error('terms') <p class="error-text">{{ $message }}</p> @enderror

                <button class="btn-primary w-full btn-lg">Buat Akun</button>
            </form>
        </div>
    </div>
</div>
@endsection
