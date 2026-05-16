@extends('layouts.app')
@section('title', 'Dashboard Saya')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 space-y-6">
    {{-- Welcome banner --}}
    <div class="card relative overflow-hidden p-6 sm:p-8 bg-gradient-to-br from-slate-900 via-slate-800 to-brand-900 text-white animate-fade-up">
        <div class="absolute inset-0 opacity-30 pointer-events-none" style="background-image: radial-gradient(circle at 82% 18%, #f43f5e 0%, transparent 48%);"></div>
        <div class="absolute inset-0 opacity-[0.06] pointer-events-none" style="background-image: linear-gradient(rgba(255,255,255,.6) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.6) 1px, transparent 1px); background-size: 48px 48px;"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-widest text-brand-200 font-semibold">Selamat datang kembali</p>
                <h1 class="text-2xl sm:text-3xl font-bold mt-1">{{ auth()->user()->name }}</h1>
                <p class="text-sm text-slate-300 mt-2">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white text-slate-800 px-4 py-2 text-sm font-medium hover:bg-slate-100 transition shadow-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Jelajahi Event
                </a>
                <a href="{{ route('contestants.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 border border-white/20 text-white px-4 py-2 text-sm font-medium hover:bg-white/20 transition backdrop-blur-sm">
                    + Tambah Koi
                </a>
            </div>
        </div>
    </div>

    {{-- Unpaid alert --}}
    @if ($stats['unpaid'] > 0)
        <a href="{{ route('registrations.index') }}" class="block card p-4 bg-amber-50 border-amber-200 hover:shadow-md transition">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 text-amber-600 shrink-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div class="flex-1">
                    <p class="font-semibold text-amber-800">Anda memiliki {{ $stats['unpaid'] }} tagihan belum lunas</p>
                    <p class="text-sm text-amber-700 mt-1">Selesaikan pembayaran sebelum batas waktu 1×24 jam agar pendaftaran tidak kadaluarsa.</p>
                </div>
                <svg class="h-5 w-5 text-amber-400 self-center shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>
    @endif

    {{-- 🎫 Tiket aktif — tampil saat user punya pendaftaran approved untuk event mendatang --}}
    @if ($activeTickets->isNotEmpty())
        <div class="card p-5 sm:p-6 bg-gradient-to-br from-emerald-50 via-white to-emerald-50 border-emerald-300 relative overflow-hidden">
            <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-emerald-100 opacity-50"></div>
            <div class="relative">
                <div class="flex items-center gap-3 mb-4">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-800">🎉 Tiket Aktif Anda</h3>
                        <p class="text-xs text-slate-600">{{ $activeTickets->count() }} event sudah lunas & disetujui — siap hadir!</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach ($activeTickets as $reg)
                        <a href="{{ route('registrations.show', $reg) }}" class="block rounded-xl bg-white border border-emerald-200 p-4 hover:shadow-md hover:border-emerald-400 transition group">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-slate-800 group-hover:text-emerald-700 transition truncate">{{ $reg->event?->title }}</p>
                                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ optional($reg->event?->start_date)->locale('id')->translatedFormat('d M Y') }}
                                    </p>
                                    @if ($reg->event?->venue)
                                        <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                            {{ $reg->event->venue->city }}
                                        </p>
                                    @endif
                                </div>
                                <span class="badge-success shrink-0">{{ $reg->items->count() }} koi</span>
                            </div>
                            <div class="mt-3 pt-3 border-t border-emerald-100 flex items-center justify-between">
                                <span class="text-xs text-emerald-600 font-medium">📥 Lihat Tiket QR</span>
                                <svg class="h-4 w-4 text-emerald-500 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- KPI cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @php
            $cards = [
                ['label' => 'Koi Saya', 'value' => $stats['contestants'], 'icon' => 'M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z', 'color' => 'from-rose-500 to-rose-600', 'href' => route('contestants.index')],
                ['label' => 'Total Pendaftaran', 'value' => $stats['registrations'], 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2', 'color' => 'from-indigo-500 to-indigo-600', 'href' => route('registrations.index')],
                ['label' => 'Menunggu Verifikasi', 'value' => $stats['pending'], 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'from-amber-500 to-amber-600', 'href' => route('registrations.index')],
                ['label' => 'Disetujui', 'value' => $stats['approved'], 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'from-emerald-500 to-emerald-600', 'href' => route('registrations.index')],
                ['label' => 'Penghargaan', 'value' => $stats['awards'], 'icon' => 'M5 4h14v3a5 5 0 11-10 0V4m10 0V4m-5 14v3m-4 0h8', 'color' => 'from-amber-500 to-orange-600', 'href' => '#my-rankings'],
            ];
        @endphp
        @foreach ($cards as $c)
            <a href="{{ $c['href'] }}" class="stat-card reveal relative overflow-hidden block group">
                <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-slate-100 opacity-60 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="relative flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold truncate">{{ $c['label'] }}</p>
                        <p class="text-2xl font-bold mt-1 text-slate-900 tabular-nums">{{ number_format($c['value']) }}</p>
                    </div>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-white bg-gradient-to-br {{ $c['color'] }} shadow-soft shrink-0 transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $c['icon'] }}"/></svg>
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Recent registrations --}}
        <div class="lg:col-span-2 card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800 flex items-center gap-2">
                    <svg class="h-4 w-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
                    Pendaftaran Terbaru
                </h3>
                <a href="{{ route('registrations.index') }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">Semua →</a>
            </div>
            @if ($recentRegistrations->isEmpty())
                <div class="py-12 text-center">
                    <svg class="h-12 w-12 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
                    <p class="mt-3 text-sm font-medium text-slate-700">Belum ada pendaftaran</p>
                    <a href="{{ route('events.index') }}" class="btn-primary btn-sm mt-4 inline-flex">Jelajahi Event</a>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($recentRegistrations as $r)
                        @php
                            $sv = $r->status?->value ?? $r->status;
                            $badge = match ($sv) {
                                'approved'  => 'badge-success',
                                'pending'   => 'badge-warning',
                                'rejected'  => 'badge-danger',
                                'expired'   => 'badge-danger',
                                'cancelled' => 'badge-neutral',
                                default     => 'badge-neutral',
                            };
                            $label = match ($sv) {
                                'pending'   => 'Menunggu',
                                'approved'  => 'Disetujui',
                                'rejected'  => 'Ditolak',
                                'expired'   => 'Kadaluarsa',
                                'cancelled' => 'Dibatalkan',
                                default     => $sv,
                            };
                        @endphp
                        <li class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/60 transition">
                            <a href="{{ route('registrations.show', $r) }}" class="flex items-center gap-3 min-w-0 flex-1">
                                <div class="h-10 w-10 rounded-lg bg-brand-50 text-brand-700 flex flex-col items-center justify-center shrink-0">
                                    <span class="text-[10px] uppercase font-semibold leading-none">{{ optional($r->event?->start_date)->locale('id')->translatedFormat('M') }}</span>
                                    <span class="text-sm font-bold leading-none mt-0.5">{{ optional($r->event?->start_date)->format('d') ?: '—' }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-800 truncate text-sm">{{ $r->event?->title ?? '—' }}</p>
                                    <p class="text-xs text-slate-500 tabular-nums">Rp {{ number_format($r->total_amount, 0, ',', '.') }}</p>
                                </div>
                            </a>
                            <div class="flex flex-col items-end gap-1 shrink-0">
                                <span class="{{ $badge }}">{{ $label }}</span>
                                @if ($r->invoice && $sv !== 'expired' && $r->payment_status !== 'paid')
                                    <a href="{{ route('invoices.show', $r->invoice) }}" class="text-xs text-brand-600 hover:underline font-medium">Bayar →</a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Upcoming events --}}
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800 flex items-center gap-2">
                    <svg class="h-4 w-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Event Mendatang
                </h3>
                <a href="{{ route('events.index') }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">Semua →</a>
            </div>
            @if ($upcomingEvents->isEmpty())
                <div class="py-8 text-center text-sm text-slate-500">Belum ada event yang akan datang.</div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($upcomingEvents as $ev)
                        <li>
                            <a href="{{ route('events.show', $ev->slug) }}" class="block px-5 py-3 hover:bg-slate-50/60 transition">
                                <p class="font-medium text-slate-800 text-sm truncate">{{ $ev->title }}</p>
                                <p class="text-xs text-slate-500 mt-1">{{ optional($ev->start_date)->locale('id')->translatedFormat('d M Y') }} · {{ $ev->venue?->city ?? 'TBA' }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- My Rankings --}}
    @if ($myRankings->isNotEmpty())
        <div id="my-rankings" class="card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="font-semibold text-slate-800 flex items-center gap-2">
                    <svg class="h-4 w-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h14v3a5 5 0 11-10 0V4m10 0V4m-5 14v3m-4 0h8"/></svg>
                    Prestasi Koi Saya
                </h3>
            </div>
            <ul class="divide-y divide-slate-100">
                @foreach ($myRankings as $r)
                    @php
                        $rank = (int) $r->rank;
                        $medal = match ($rank) {
                            1 => '🥇', 2 => '🥈', 3 => '🥉', default => null,
                        };
                    @endphp
                    <li class="px-5 py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="text-2xl shrink-0">{{ $medal ?? '🏅' }}</span>
                            <div class="min-w-0">
                                <p class="font-medium text-slate-800 truncate">{{ $r->registrationItem?->contestant?->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $r->event?->title }} · {{ $r->category?->name ?? '—' }}</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="font-bold text-slate-800">Rank #{{ $rank }}</p>
                            @if ($r->award)<p class="text-xs text-amber-600">{{ $r->award }}</p>@endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection
