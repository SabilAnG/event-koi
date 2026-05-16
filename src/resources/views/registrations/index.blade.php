@extends('layouts.app')
@section('title', 'Pendaftaran Saya')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 space-y-5">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-800">Pendaftaran Saya</h1>
        <p class="text-sm text-slate-500 mt-1">Riwayat semua pendaftaran event Anda</p>
    </div>

    @if ($registrations->isEmpty())
        <div class="card p-12 text-center">
            <svg class="h-12 w-12 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
            <p class="mt-3 text-base font-medium text-slate-700">Belum ada pendaftaran</p>
            <p class="mt-1 text-sm text-slate-500">Mulai dengan menjelajahi event yang sedang buka pendaftaran.</p>
            <a href="{{ route('events.index') }}" class="btn-primary mt-5 inline-flex">Jelajahi Event</a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4">
        @foreach($registrations as $r)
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
                $payBadge = $r->payment_status === 'paid' ? 'badge-success' : ($r->payment_status === 'expired' ? 'badge-danger' : 'badge-warning');
            @endphp
            <div class="card p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-start gap-4 min-w-0 flex-1">
                        <div class="h-14 w-14 rounded-xl bg-brand-50 text-brand-700 flex flex-col items-center justify-center shrink-0">
                            <span class="text-[10px] uppercase font-semibold leading-none">{{ optional($r->event?->start_date)->locale('id')->translatedFormat('M') }}</span>
                            <span class="text-lg font-bold leading-none mt-0.5">{{ optional($r->event?->start_date)->format('d') ?: '—' }}</span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-slate-800 truncate">{{ optional($r->event)->title }}</h3>
                            <p class="text-xs font-mono text-slate-500 mt-0.5">{{ $r->invoice_number }}</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <span class="{{ $badge }}">{{ $label }}</span>
                                <span class="{{ $payBadge }}">{{ $r->payment_status === 'paid' ? 'Lunas' : ($r->payment_status === 'expired' ? 'Kadaluarsa' : 'Belum bayar') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-500">Total</p>
                        <p class="text-lg font-bold text-slate-800 tabular-nums">Rp {{ number_format($r->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('registrations.show', $r) }}" class="text-sm text-brand-600 hover:underline font-medium">Lihat detail →</a>
                    <div class="flex flex-wrap gap-2">
                        @if ($sv === 'expired' && $r->event?->isRegistrationOpen())
                            <a href="{{ route('registrations.create', $r->event) }}" class="btn-success btn-sm">↻ Daftar Ulang</a>
                        @elseif ($r->invoice && $r->payment_status !== 'paid' && $sv !== 'expired' && $sv !== 'cancelled')
                            <a href="{{ route('invoices.show', $r->invoice) }}" class="btn-primary btn-sm">Bayar Sekarang</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
        </div>

        <div>{{ $registrations->links() }}</div>
    @endif
</div>
@endsection
