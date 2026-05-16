@extends('layouts.app')
@section('title', 'Beranda · '.config('app.name'))

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-brand-900 text-white">
    <div class="absolute inset-0 opacity-40 pointer-events-none" style="background-image: radial-gradient(circle at 80% 15%, #f43f5e 0%, transparent 45%), radial-gradient(circle at 15% 85%, #be123c 0%, transparent 45%);"></div>
    <div class="absolute inset-0 opacity-[0.07] pointer-events-none" style="background-image: linear-gradient(rgba(255,255,255,.6) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.6) 1px, transparent 1px); background-size: 56px 56px;"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 lg:py-24 grid lg:grid-cols-2 gap-10 items-center">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur border border-white/20 px-3 py-1 text-xs font-semibold text-brand-200 uppercase tracking-widest animate-fade-up">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75 animate-ping"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                </span>
                {{ $stats['events'] }} Event Aktif
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mt-4 text-balance animate-fade-up" style="animation-delay:.06s">
                Platform Event <span class="gradient-text">Koi Show</span> Nasional
            </h1>
            <p class="mt-5 text-lg text-slate-300 max-w-xl animate-fade-up" style="animation-delay:.12s">Kelola pendaftaran, kontestan, penjurian, dan ranking koi Anda — semua dalam satu platform modern, realtime, dan mudah dipakai.</p>
            <div class="mt-8 flex flex-wrap gap-3 animate-fade-up" style="animation-delay:.18s">
                <a href="{{ route('events.index') }}" class="group inline-flex items-center gap-2 rounded-xl bg-white text-slate-900 px-5 py-3 text-sm font-semibold hover:bg-slate-100 transition-all duration-200 shadow-elevated active:scale-[.97]">
                    Jelajahi Event
                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 border border-white/20 text-white px-5 py-3 text-sm font-semibold hover:bg-white/20 transition backdrop-blur-sm active:scale-[.97]">
                        Daftar Gratis
                    </a>
                @endguest
            </div>
            <div class="mt-10 grid grid-cols-3 gap-6 max-w-md animate-fade-up" style="animation-delay:.24s">
                <div>
                    <p class="text-3xl font-bold tabular-nums">{{ number_format($stats['events']) }}</p>
                    <p class="text-xs text-slate-400 uppercase tracking-wider mt-1">Event</p>
                </div>
                <div>
                    <p class="text-3xl font-bold tabular-nums">{{ number_format($stats['contestants']) }}</p>
                    <p class="text-xs text-slate-400 uppercase tracking-wider mt-1">Kontestan</p>
                </div>
                <div>
                    <p class="text-3xl font-bold tabular-nums">{{ number_format($stats['registrations']) }}</p>
                    <p class="text-xs text-slate-400 uppercase tracking-wider mt-1">Pendaftaran</p>
                </div>
            </div>
        </div>

        {{-- Hero card with featured events --}}
        <div class="hidden lg:block animate-fade-up" style="animation-delay:.3s">
            <div class="relative">
                <div class="absolute -top-4 -left-4 h-32 w-32 rounded-full bg-brand-500 opacity-25 blur-3xl animate-float"></div>
                <div class="absolute -bottom-4 -right-4 h-40 w-40 rounded-full bg-amber-500 opacity-20 blur-3xl animate-float" style="animation-delay:-3s"></div>

                <div class="relative card-glass rounded-3xl shadow-elevated p-6 text-slate-800">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold">🎉 Event Pilihan</h3>
                        <a href="{{ route('events.index') }}" class="text-xs text-brand-600 font-medium">Lihat semua →</a>
                    </div>
                    @if ($featured->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada event pilihan.</p>
                    @else
                        <div class="space-y-3">
                            @foreach ($featured as $event)
                                <a href="{{ route('events.show', $event->slug) }}" class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 hover:border-brand-400 hover:shadow-md transition group">
                                    <div class="h-12 w-12 rounded-lg bg-brand-50 text-brand-700 flex flex-col items-center justify-center shrink-0">
                                        <span class="text-[10px] uppercase font-semibold leading-none">{{ optional($event->start_date)->locale('id')->translatedFormat('M') }}</span>
                                        <span class="text-base font-bold leading-none mt-0.5">{{ optional($event->start_date)->format('d') }}</span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-medium text-slate-800 truncate group-hover:text-brand-700 transition">{{ $event->title }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $event->venue?->city ?? 'TBA' }}</p>
                                    </div>
                                    <svg class="h-4 w-4 text-slate-300 group-hover:text-brand-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Live Events --}}
@if ($ongoing->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-10">
    <div class="card p-5 bg-gradient-to-r from-emerald-50 to-white border-emerald-200">
        <div class="flex items-center gap-3">
            <span class="relative flex h-3 w-3">
                <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75 animate-ping"></span>
                <span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-500"></span>
            </span>
            <p class="font-semibold text-emerald-800">Event sedang berlangsung sekarang</p>
        </div>
        <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
            @foreach ($ongoing as $event)
                <a href="{{ route('events.leaderboard', $event->slug) }}" class="rounded-xl bg-white p-3 hover:shadow-md transition border border-emerald-100">
                    <p class="font-medium text-slate-800 truncate">{{ $event->title }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $event->venue?->city }} · Live Leaderboard →</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Upcoming events --}}
<section class="mx-auto max-w-7xl px-4 py-12">
    <div class="flex items-end justify-between mb-6">
        <div>
            <p class="text-xs uppercase tracking-widest text-brand-600 font-semibold">Event Mendatang</p>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-800 mt-1">Bergabunglah dengan event terdekat</h2>
        </div>
        <a href="{{ route('events.index') }}" class="hidden sm:inline text-sm text-brand-600 font-medium">Lihat semua →</a>
    </div>

    @if ($upcoming->isEmpty())
        <div class="card p-10 text-center text-slate-500">Belum ada event yang akan datang.</div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($upcoming as $event)
                <div class="reveal">@include('events._card', ['event' => $event])</div>
            @endforeach
        </div>
    @endif
</section>

{{-- How it works --}}
<section class="bg-white border-y border-slate-200">
    <div class="mx-auto max-w-7xl px-4 py-16">
        <div class="text-center max-w-2xl mx-auto">
            <p class="text-xs uppercase tracking-widest text-brand-600 font-semibold">Bagaimana Cara Kerjanya</p>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-800 mt-2">Daftar & ikuti event hanya dalam 4 langkah</h2>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $steps = [
                    ['n' => '01', 'title' => 'Buat Akun', 'desc' => 'Daftar gratis dalam 1 menit. Cukup nama, email, dan nomor WhatsApp.', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['n' => '02', 'title' => 'Daftarkan Koi', 'desc' => 'Tambahkan profil koi Anda lengkap dengan foto, breed, dan ukuran.', 'icon' => 'M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z'],
                    ['n' => '03', 'title' => 'Daftar Event & Bayar', 'desc' => 'Pilih event & kategori. Transfer manual ke rekening admin, upload bukti.', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['n' => '04', 'title' => 'Hadiri & Pantau Hasil', 'desc' => 'Dapatkan tiket QR. Hari event tinggal datang dan pantau leaderboard live.', 'icon' => 'M5 4h14v3a5 5 0 11-10 0V4m10 0V4m-5 14v3m-4 0h8'],
                ];
            @endphp

            @foreach ($steps as $i => $step)
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-white mb-4 shadow-sm">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $step['icon'] }}"/></svg>
                    </div>
                    <p class="text-xs font-mono font-bold text-brand-600">{{ $step['n'] }}</p>
                    <h3 class="font-semibold text-slate-800 mt-1">{{ $step['title'] }}</h3>
                    <p class="text-sm text-slate-500 mt-2">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Leagues --}}
@if ($leagues->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-12">
    <div class="flex items-end justify-between mb-6">
        <div>
            <p class="text-xs uppercase tracking-widest text-brand-600 font-semibold">Liga Aktif</p>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-800 mt-1">Kompetisi multi-event berhadiah</h2>
        </div>
        <a href="{{ route('leagues.index') }}" class="hidden sm:inline text-sm text-brand-600 font-medium">Lihat semua →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach ($leagues as $league)
            <a href="{{ route('leagues.show', $league) }}" class="card-hover reveal p-5 group">
                <span class="badge-info text-xs uppercase">{{ $league->scope }}</span>
                <h3 class="font-semibold text-slate-800 mt-3 group-hover:text-brand-700 transition">{{ $league->name }}</h3>
                @if ($league->description)
                    <p class="text-sm text-slate-500 mt-2 line-clamp-2">{{ $league->description }}</p>
                @endif
                <p class="text-sm text-brand-600 font-medium mt-4 inline-flex items-center gap-1">
                    Lihat klasemen
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </p>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- CTA --}}
@guest
<section class="mx-auto max-w-7xl px-4 py-12">
    <div class="card relative overflow-hidden p-8 sm:p-12 bg-gradient-to-br from-brand-600 to-brand-800 text-white text-center">
        <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(circle at 50% 0%, #fff 0%, transparent 50%);"></div>
        <div class="relative max-w-2xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold">Siap memamerkan koi terbaik Anda?</h2>
            <p class="mt-3 text-brand-100">Bergabung sekarang — gratis, mudah, dan terhubung dengan ribuan komunitas penggemar koi di Indonesia.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-white text-brand-700 px-6 py-3 text-sm font-semibold hover:bg-slate-100 transition">Daftar Sekarang</a>
                <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 border border-white/30 text-white px-6 py-3 text-sm font-semibold hover:bg-white/20 transition">Lihat Event</a>
            </div>
        </div>
    </div>
</section>
@endguest
@endsection
