@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Hero / Header --}}
    <div class="card relative overflow-hidden p-6 sm:p-8 bg-gradient-to-br from-slate-900 via-slate-800 to-brand-900 text-white">
        <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(circle at 80% 20%, #fa5252 0%, transparent 50%), radial-gradient(circle at 20% 80%, #f03e3e 0%, transparent 50%);"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-widest text-brand-200 font-semibold">Selamat datang kembali</p>
                <h2 class="text-2xl sm:text-3xl font-bold mt-1">{{ auth()->user()->name }}</h2>
                <p class="text-sm text-slate-300 mt-2">{{ now()->locale('id')->translatedFormat('l, d F Y') }} · Ringkasan operasional Koi Show</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white text-slate-800 px-4 py-2 text-sm font-medium hover:bg-slate-100 transition shadow-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Event Baru
                </a>
                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 border border-white/20 text-white px-4 py-2 text-sm font-medium hover:bg-white/20 transition backdrop-blur-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Lihat Laporan
                </a>
            </div>
        </div>
    </div>

    {{-- KPI cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @php
            $kpis = [
                [
                    'label'  => 'Total Event',
                    'value'  => number_format($stats['events_total']),
                    'sub'    => $stats['events_upcoming'].' akan datang · '.$stats['events_published'].' publish',
                    'icon'   => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                    'tint'   => 'from-indigo-500 to-indigo-600',
                    'bg'     => 'bg-indigo-50',
                    'text'   => 'text-indigo-700',
                    'href'   => route('admin.events.index'),
                ],
                [
                    'label'  => 'Pendaftaran',
                    'value'  => number_format($stats['registrations']),
                    'sub'    => $stats['registrations_pending'].' pending verifikasi',
                    'icon'   => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                    'tint'   => 'from-amber-500 to-amber-600',
                    'bg'     => 'bg-amber-50',
                    'text'   => 'text-amber-700',
                    'href'   => route('admin.registrations.index'),
                ],
                [
                    'label'  => 'Kontestan',
                    'value'  => number_format($stats['contestants']),
                    'sub'    => $stats['judges'].' juri aktif',
                    'icon'   => 'M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z',
                    'tint'   => 'from-rose-500 to-rose-600',
                    'bg'     => 'bg-rose-50',
                    'text'   => 'text-rose-700',
                    'href'   => route('admin.contestants.index'),
                ],
                [
                    'label'  => 'Pengguna',
                    'value'  => number_format($stats['users']),
                    'sub'    => 'akun terdaftar',
                    'icon'   => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                    'tint'   => 'from-emerald-500 to-emerald-600',
                    'bg'     => 'bg-emerald-50',
                    'text'   => 'text-emerald-700',
                    'href'   => auth()->user()->hasRole('super-admin') ? route('admin.users.index') : null,
                ],
            ];
        @endphp

        @foreach ($kpis as $kpi)
            <div class="stat-card relative overflow-hidden">
                <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full {{ $kpi['bg'] }} opacity-60"></div>
                <div class="relative">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">{{ $kpi['label'] }}</p>
                            <p class="text-3xl font-bold mt-2 text-slate-800 tabular-nums">{{ $kpi['value'] }}</p>
                        </div>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-white bg-gradient-to-br {{ $kpi['tint'] }} shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $kpi['icon'] }}"/></svg>
                        </span>
                    </div>
                    <div class="mt-3 flex items-center justify-between text-xs">
                        <span class="text-slate-500 truncate">{{ $kpi['sub'] }}</span>
                        @if ($kpi['href'])
                            <a href="{{ $kpi['href'] }}" class="shrink-0 {{ $kpi['text'] }} hover:underline font-medium">Lihat →</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Revenue --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="card p-6 relative overflow-hidden">
            <div class="absolute -right-6 -bottom-6 h-32 w-32 rounded-full bg-emerald-100 opacity-50"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-emerald-700 font-semibold">Pendapatan Lunas</p>
                    <p class="text-3xl font-bold mt-2 text-slate-800 tabular-nums">
                        Rp {{ number_format($stats['revenue_paid'], 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500 mt-1">Total invoice berstatus lunas</p>
                </div>
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-md">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
        </div>
        <div class="card p-6 relative overflow-hidden">
            <div class="absolute -right-6 -bottom-6 h-32 w-32 rounded-full bg-amber-100 opacity-50"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wider text-amber-700 font-semibold">Tagihan Belum Lunas</p>
                    <p class="text-3xl font-bold mt-2 text-slate-800 tabular-nums">
                        Rp {{ number_format($stats['revenue_pending'], 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500 mt-1">Invoice menunggu pembayaran</p>
                </div>
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 text-white shadow-md">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
        </div>
    </div>

    {{-- Two columns --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800 flex items-center gap-2">
                    <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Event Mendatang
                </h3>
                <a href="{{ route('admin.events.index') }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">Semua →</a>
            </div>
            @if ($upcomingEvents->isEmpty())
                @include('admin._partials.empty-state', [
                    'title' => 'Belum ada event mendatang',
                    'description' => 'Buat event pertama Anda untuk mulai menerima pendaftaran.',
                ])
                <div class="px-5 pb-5 text-center">
                    <a href="{{ route('admin.events.create') }}" class="btn-primary btn-sm inline-flex">+ Buat Event</a>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($upcomingEvents as $ev)
                        <li class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/60 transition">
                            <div class="min-w-0 flex items-center gap-3">
                                <div class="h-10 w-10 rounded-lg bg-brand-50 text-brand-700 flex flex-col items-center justify-center shrink-0">
                                    <span class="text-[10px] uppercase font-semibold leading-none">{{ optional($ev->start_date)->locale('id')->translatedFormat('M') }}</span>
                                    <span class="text-sm font-bold leading-none mt-0.5">{{ optional($ev->start_date)->format('d') ?: '—' }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-800 truncate">{{ $ev->title }}</p>
                                    <p class="text-xs text-slate-500">{{ optional($ev->start_date)->locale('id')->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.events.edit', $ev) }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium shrink-0">Kelola →</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800 flex items-center gap-2">
                    <svg class="h-4 w-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Pendaftaran Terbaru
                </h3>
                <a href="{{ route('admin.registrations.index') }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">Semua →</a>
            </div>
            @if ($recentRegistrations->isEmpty())
                @include('admin._partials.empty-state', ['title' => 'Belum ada pendaftaran', 'description' => 'Pendaftaran event akan muncul di sini.'])
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($recentRegistrations as $r)
                        <li class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/60 transition">
                            <div class="min-w-0 flex items-center gap-3">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-slate-400 to-slate-600 text-white flex items-center justify-center text-xs font-semibold shrink-0">
                                    {{ \Illuminate\Support\Str::of($r->user?->name ?? '?')->substr(0,1)->upper() }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-800 truncate text-sm">{{ $r->user?->name ?? '—' }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ $r->event?->title ?? '—' }}</p>
                                </div>
                            </div>
                            @php
                                $statusVal = $r->status?->value ?? $r->status;
                                $badge = match ($statusVal) {
                                    'approved'  => 'badge-success',
                                    'pending'   => 'badge-warning',
                                    'rejected'  => 'badge-danger',
                                    'cancelled' => 'badge-neutral',
                                    default     => 'badge-neutral',
                                };
                            @endphp
                            <span class="{{ $badge }} shrink-0">{{ $statusVal }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="card p-5 sm:p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @php
                $quickActions = [
                    ['href' => route('admin.events.create'),    'title' => 'Event Baru',     'desc' => 'Tambah koi show', 'icon' => 'M12 4v16m8-8H4', 'color' => 'text-brand-600 group-hover:bg-brand-50 group-hover:border-brand-400'],
                    ['href' => route('admin.venues.create'),    'title' => 'Venue Baru',     'desc' => 'Lokasi acara', 'icon' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m-6 3l6-3', 'color' => 'text-indigo-600 group-hover:bg-indigo-50 group-hover:border-indigo-400'],
                    ['href' => route('admin.judges.index'),     'title' => 'Kelola Juri',    'desc' => 'Tugaskan juri', 'icon' => 'M14 6l7 7-4 4-7-7m-3 3l3-3m-3 3l-4 4 3 3 4-4M3 21h6', 'color' => 'text-amber-600 group-hover:bg-amber-50 group-hover:border-amber-400'],
                    ['href' => route('admin.reports.index'),    'title' => 'Laporan',        'desc' => 'Statistik', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'color' => 'text-emerald-600 group-hover:bg-emerald-50 group-hover:border-emerald-400'],
                ];
            @endphp
            @foreach ($quickActions as $a)
                <a href="{{ $a['href'] }}" class="group rounded-xl border border-slate-200 p-4 hover:shadow-sm transition">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 {{ $a['color'] }} transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $a['icon'] }}"/></svg>
                    </span>
                    <p class="text-sm font-semibold text-slate-800 mt-3">{{ $a['title'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $a['desc'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
