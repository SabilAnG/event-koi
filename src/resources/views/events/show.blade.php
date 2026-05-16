@extends('layouts.app')
@section('title', $event->title)

@php
    $statusVal = $event->status?->value ?? $event->status;
    $isOpen    = $event->isRegistrationOpen();
    $statusBadge = match ($statusVal) {
        'published' => ['Buka pendaftaran', 'bg-emerald-500'],
        'ongoing'   => ['Sedang berlangsung', 'bg-amber-500'],
        'finished'  => ['Selesai', 'bg-slate-500'],
        'cancelled' => ['Dibatalkan', 'bg-rose-500'],
        default     => ['Coming soon', 'bg-sky-500'],
    };
@endphp

@section('content')
{{-- Hero --}}
<section class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-brand-900 text-white overflow-hidden">
    @if ($event->banner)
        <div class="absolute inset-0 opacity-30">
            <img src="{{ asset('storage/'.$event->banner) }}" alt="" class="w-full h-full object-cover">
        </div>
    @endif
    <div class="absolute inset-0 opacity-30 pointer-events-none" style="background-image: radial-gradient(circle at 80% 30%, #fa5252 0%, transparent 60%);"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-12 lg:py-16">
        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-300 hover:text-white transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke daftar event
        </a>
        <div class="mt-4 flex items-center gap-3 flex-wrap">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur border border-white/20 px-3 py-1 text-xs font-medium">
                <span class="h-2 w-2 rounded-full {{ $statusBadge[1] }}"></span>
                {{ $statusBadge[0] }}
            </span>
            @if ($event->is_featured)
                <span class="badge bg-amber-100 text-amber-700">⭐ Featured</span>
            @endif
        </div>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-3 max-w-3xl text-balance">{{ $event->title }}</h1>
        <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-slate-300">
            <span class="inline-flex items-center gap-1.5">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                {{ optional($event->start_date)->locale('id')->translatedFormat('d F Y') }}
                @if ($event->end_date && !$event->end_date->isSameDay($event->start_date))
                    — {{ $event->end_date->locale('id')->translatedFormat('d F Y') }}
                @endif
            </span>
            @if ($event->venue)
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $event->venue->name }}, {{ $event->venue->city }}
                </span>
            @endif
        </div>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Main column --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- About --}}
        <div class="card p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-slate-800">Tentang Event</h2>
            <div class="mt-3 prose prose-sm prose-slate max-w-none text-slate-600 leading-relaxed">
                {!! nl2br(e($event->description)) !!}
            </div>
        </div>

        {{-- Categories --}}
        @if ($event->categories->isNotEmpty())
        <div class="card p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-slate-800">Kategori Lomba</h2>
                <span class="text-xs text-slate-500">{{ $event->categories->count() }} kategori</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($event->categories as $cat)
                    <div class="rounded-xl border border-slate-200 p-4 hover:border-brand-400 transition">
                        <div class="flex items-start justify-between">
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-800">{{ $cat->name }}</p>
                                @if($cat->code)
                                    <p class="text-xs text-slate-400 font-mono mt-0.5">{{ $cat->code }}</p>
                                @endif
                            </div>
                            <span class="badge-brand shrink-0">Rp {{ number_format($cat->fee, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-3 flex items-center gap-2 text-xs text-slate-500">
                            @if($cat->size_range)
                                <span class="inline-flex items-center gap-1">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3-3 3 3M3 6h12M3 6v12m12-12l3-3m-3 3l3 3m-3-3v12m0 0l3 3m-3-3l-3 3m-6-6h12"/></svg>
                                    {{ $cat->size_range }}
                                </span>
                            @endif
                            @if($cat->quota)
                                <span class="inline-flex items-center gap-1">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857"/></svg>
                                    Quota {{ $cat->quota }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Schedule --}}
        @if ($event->schedules->isNotEmpty())
        <div class="card p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Jadwal Acara</h2>
            <ul class="space-y-3">
                @foreach($event->schedules->sortBy('starts_at') as $sched)
                    <li class="flex gap-4">
                        <div class="flex flex-col items-center shrink-0">
                            <div class="h-10 w-10 rounded-lg bg-brand-50 text-brand-700 flex flex-col items-center justify-center">
                                <span class="text-[10px] uppercase font-semibold leading-none">{{ optional($sched->starts_at)->locale('id')->translatedFormat('M') }}</span>
                                <span class="text-xs font-bold leading-none mt-0.5">{{ optional($sched->starts_at)->format('d') }}</span>
                            </div>
                            <div class="w-px h-full bg-slate-200 mt-2"></div>
                        </div>
                        <div class="pb-3">
                            <p class="text-xs text-slate-500 font-mono">{{ optional($sched->starts_at)->format('H:i') }} WIB</p>
                            <p class="font-medium text-slate-800 mt-0.5">{{ $sched->title }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    {{-- Sidebar --}}
    <aside class="space-y-5 lg:sticky lg:top-20 lg:self-start">
        <div class="card p-5 sm:p-6">
            @if ($event->entry_fee > 0)
                <p class="text-sm text-slate-500">Biaya pendaftaran mulai dari</p>
                <p class="text-2xl font-bold text-slate-800 mt-1 tabular-nums">Rp {{ number_format($event->entry_fee, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-1">per kontestan, tergantung kategori</p>
            @else
                <p class="text-sm font-semibold text-emerald-700">Pendaftaran Gratis</p>
            @endif

            @auth
                @if($isOpen)
                    @can('create', App\Models\Registration::class)
                        <a href="{{ route('registrations.create', $event) }}" class="btn-primary w-full mt-4">Daftar Sekarang</a>
                        @if ($event->registration_close)
                            <p class="text-xs text-slate-500 mt-2 text-center">Pendaftaran tutup {{ $event->registration_close->locale('id')->translatedFormat('d M Y · H:i') }}</p>
                        @endif
                    @else
                        <button disabled class="btn-ghost w-full mt-4 cursor-not-allowed opacity-60">Role Anda tidak bisa daftar</button>
                        <p class="text-xs text-slate-500 mt-2 text-center">Akun ini tidak memiliki izin untuk mendaftar event.</p>
                    @endcan
                @else
                    <button disabled class="btn-ghost w-full mt-4 cursor-not-allowed opacity-60">Pendaftaran ditutup</button>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-primary w-full mt-4">Masuk untuk Mendaftar</a>
                <p class="text-xs text-slate-500 mt-2 text-center">Belum punya akun? <a href="{{ route('register') }}" class="text-brand-600 hover:underline">Daftar di sini</a></p>
            @endauth
        </div>

        <div class="card p-5 sm:p-6">
            <h3 class="font-semibold text-slate-800 text-sm">Detail Acara</h3>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex items-start gap-3">
                    <svg class="h-4 w-4 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <div>
                        <dt class="text-xs text-slate-500">Tanggal</dt>
                        <dd class="font-medium">{{ optional($event->start_date)->locale('id')->translatedFormat('d M Y') }}@if($event->end_date && !$event->end_date->isSameDay($event->start_date))<br>s/d {{ $event->end_date->locale('id')->translatedFormat('d M Y') }}@endif</dd>
                    </div>
                </div>
                @if ($event->venue)
                    <div class="flex items-start gap-3">
                        <svg class="h-4 w-4 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <div>
                            <dt class="text-xs text-slate-500">Lokasi</dt>
                            <dd class="font-medium">{{ $event->venue->name }}</dd>
                            <dd class="text-xs text-slate-500">{{ $event->venue->city }}, {{ $event->venue->province }}</dd>
                        </div>
                    </div>
                @endif
                @if ($event->max_contestants)
                    <div class="flex items-start gap-3">
                        <svg class="h-4 w-4 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/></svg>
                        <div>
                            <dt class="text-xs text-slate-500">Quota</dt>
                            <dd class="font-medium">Maks {{ number_format($event->max_contestants) }} kontestan</dd>
                        </div>
                    </div>
                @endif
            </dl>
        </div>

        @if ($statusVal === 'ongoing' || $statusVal === 'finished')
            <a href="{{ route('events.leaderboard', $event->slug) }}" class="block card p-5 sm:p-6 hover:shadow-md transition group">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h14v3a5 5 0 11-10 0V4m10 0V4m-5 14v3m-4 0h8"/></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-slate-800 group-hover:text-brand-700 transition">Lihat Leaderboard</p>
                        <p class="text-xs text-slate-500">Hasil penjurian terbaru</p>
                    </div>
                </div>
            </a>
        @endif
    </aside>
</div>
@endsection
