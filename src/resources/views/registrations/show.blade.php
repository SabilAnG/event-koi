@extends('layouts.app')
@section('title', 'Detail Pendaftaran')

@php
    $sv = $registration->status?->value ?? $registration->status;
    $label = match ($sv) {
        'pending'   => 'Menunggu Verifikasi',
        'approved'  => 'Disetujui',
        'rejected'  => 'Ditolak',
        'expired'   => 'Kadaluarsa',
        'cancelled' => 'Dibatalkan',
        default     => ucfirst($sv),
    };
    $badge = match ($sv) {
        'approved'  => 'bg-emerald-500',
        'pending'   => 'bg-amber-500',
        'rejected'  => 'bg-rose-500',
        'expired'   => 'bg-rose-500',
        'cancelled' => 'bg-slate-500',
        default     => 'bg-slate-500',
    };
@endphp

@php
    $isPaid = $registration->payment_status === 'paid';
    $isApproved = $sv === 'approved';
@endphp

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 space-y-5">
    <a href="{{ route('registrations.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke daftar pendaftaran
    </a>

    {{-- 🎉 Success banner — tampil saat lunas+approved --}}
    @if ($isPaid && $isApproved)
        <div class="card p-5 sm:p-6 bg-gradient-to-br from-emerald-50 via-white to-emerald-50 border-emerald-300 shadow-sm relative overflow-hidden">
            <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-emerald-100 opacity-50"></div>
            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-white shadow-md shrink-0">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-emerald-800">🎉 Anda siap hadir di event!</h2>
                        <p class="text-sm text-emerald-700 mt-1">Pembayaran lunas & pendaftaran disetujui. Download tiket QR & bawa ke lokasi event.</p>
                    </div>
                </div>
                <a href="#tiket" class="btn-success shrink-0">📥 Download Tiket QR</a>
            </div>
        </div>
    @elseif ($isPaid && !$isApproved)
        <div class="card p-5 bg-sky-50 border-sky-200">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <p class="font-semibold text-sky-800">Pembayaran Lunas</p>
                    <p class="text-sm text-sky-700">Menunggu admin menyetujui pendaftaran. Tiket akan aktif setelah disetujui.</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Header --}}
    <div class="card p-5 sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-mono text-slate-500">{{ $registration->invoice_number }}</p>
                <h1 class="text-2xl font-bold text-slate-800 mt-1">{{ optional($registration->event)->title }}</h1>
                @if ($registration->event?->venue)
                    <p class="text-sm text-slate-500 mt-1">{{ $registration->event->venue->name }}, {{ $registration->event->venue->city }}</p>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-medium">
                    <span class="h-2 w-2 rounded-full {{ $badge }}"></span>
                    {{ $label }}
                </span>
            </div>
        </div>

        <div class="mt-5 pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs text-slate-500">Total tagihan</p>
                <p class="text-2xl font-bold text-slate-800 tabular-nums">Rp {{ number_format($registration->total_amount, 0, ',', '.') }}</p>
            </div>
            @if($registration->invoice && $registration->payment_status !== 'paid' && $sv !== 'expired' && $sv !== 'cancelled')
                <a href="{{ route('invoices.show', $registration->invoice) }}" class="btn-primary">Bayar Sekarang →</a>
            @elseif($sv === 'expired' && $registration->event?->isRegistrationOpen())
                <a href="{{ route('registrations.create', $registration->event) }}" class="btn-success">↻ Daftar Ulang</a>
            @elseif($registration->payment_status === 'paid' && $sv === 'approved')
                <span class="badge-success">✓ Lunas & Disetujui</span>
            @endif
        </div>
    </div>

    {{-- Progress timeline --}}
    @php
        $steps = [
            ['key' => 'created', 'label' => 'Pendaftaran dibuat', 'done' => true],
            ['key' => 'paid',    'label' => 'Pembayaran lunas',   'done' => $registration->payment_status === 'paid'],
            ['key' => 'verified','label' => 'Diverifikasi admin', 'done' => $sv === 'approved'],
            ['key' => 'event',   'label' => 'Hadir di event',      'done' => $registration->items->contains(fn ($i) => $i->checked_in_at !== null)],
        ];
    @endphp
    <div class="card p-5 sm:p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Status Pendaftaran</h2>
        <ol class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-0">
            @foreach ($steps as $i => $step)
                <li class="flex items-center gap-3 sm:flex-col sm:gap-2 sm:flex-1 sm:text-center">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold shrink-0 {{ $step['done'] ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-500' }}">
                        @if ($step['done'])
                            ✓
                        @else
                            {{ $i + 1 }}
                        @endif
                    </span>
                    <span class="text-xs {{ $step['done'] ? 'text-emerald-700 font-medium' : 'text-slate-500' }}">{{ $step['label'] }}</span>
                </li>
                @if (!$loop->last)
                    <li class="hidden sm:block h-0.5 flex-1 {{ $steps[$i+1]['done'] ?? false ? 'bg-emerald-500' : 'bg-slate-200' }}"></li>
                @endif
            @endforeach
        </ol>
    </div>

    {{-- Items --}}
    <div id="tiket" class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-800">{{ $isApproved ? '🎫 Tiket Koi Anda' : 'Koi Terdaftar' }} ({{ $registration->items->count() }})</h2>
            @if ($isApproved)
                <span class="badge-success text-xs">Semua tiket aktif</span>
            @endif
        </div>
        <ul class="divide-y divide-slate-100">
            @foreach($registration->items as $item)
                <li class="px-5 py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium text-slate-800 truncate">{{ optional($item->contestant)->name }}</p>
                        <p class="text-xs text-slate-500">{{ optional($item->eventCategory)->name ?? 'Tanpa kategori' }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        @if($item->checked_in_at)
                            <span class="badge-success text-xs" title="Check-in {{ \Illuminate\Support\Carbon::parse($item->checked_in_at)->locale('id')->translatedFormat('d M Y H:i') }} WIB">✓ Sudah hadir</span>
                        @endif
                        <span class="text-sm tabular-nums text-slate-700">Rp {{ number_format($item->fee, 0, ',', '.') }}</span>
                        @if($sv === 'approved')
                            <a href="{{ route('tickets.pdf', $item) }}" target="_blank" class="btn-ghost btn-sm">🎟️ Tiket QR</a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
