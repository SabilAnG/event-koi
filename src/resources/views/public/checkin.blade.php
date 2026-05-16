@extends('layouts.app')
@section('title', 'Check-in Event')

@section('content')
<div class="mx-auto max-w-xl px-4 py-10">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Check-in Kehadiran</h1>
        <p class="text-sm text-slate-500 mt-1">Tanda hadir peserta {{ config('app.name') }}</p>
    </div>

    @if ($result['valid'])
        <div class="card overflow-hidden animate-scale-in">
            <div class="bg-gradient-to-br {{ $result['already'] ? 'from-sky-500 to-sky-700' : 'from-emerald-500 to-emerald-700' }} text-white p-6 text-center">
                <div class="mx-auto h-16 w-16 rounded-full bg-white/20 flex items-center justify-center">
                    <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                @if ($result['already'])
                    <h2 class="text-xl font-bold mt-3">✓ SUDAH CHECK-IN</h2>
                    <p class="text-sm text-sky-100 mt-1">Kehadiran Anda sudah tercatat sebelumnya</p>
                @else
                    <h2 class="text-xl font-bold mt-3">✓ CHECK-IN BERHASIL</h2>
                    <p class="text-sm text-emerald-100 mt-1">Selamat datang! Kehadiran Anda tercatat</p>
                @endif
            </div>
            <div class="p-6">
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-center text-sm text-emerald-800 mb-4">
                    Status: <span class="font-bold">SUDAH HADIR</span>
                    @if ($result['at'])
                        <span class="block text-xs text-emerald-600 mt-0.5">
                            {{ \Illuminate\Support\Carbon::parse($result['at'])->locale('id')->translatedFormat('d F Y · H:i') }} WIB
                        </span>
                    @endif
                </div>
                <dl class="space-y-3">
                    @foreach ($result['data'] as $k => $v)
                        @continue(empty($v))
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-2">
                            <dt class="text-sm text-slate-500 capitalize">{{ str_replace('_', ' ', $k) }}</dt>
                            <dd class="text-sm font-medium text-slate-800 text-right">{{ $v }}</dd>
                        </div>
                    @endforeach
                </dl>
                <p class="text-xs text-slate-400 mt-4 break-all text-center">Kode tiket: {{ $result['code'] }}</p>
            </div>
        </div>
    @else
        <div class="card overflow-hidden animate-scale-in">
            <div class="bg-gradient-to-br from-rose-500 to-rose-700 text-white p-6 text-center">
                <div class="mx-auto h-16 w-16 rounded-full bg-white/20 flex items-center justify-center">
                    <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <h2 class="text-xl font-bold mt-3">✕ CHECK-IN GAGAL</h2>
                <p class="text-sm text-rose-100 mt-1">Kehadiran tidak dapat dicatat</p>
            </div>
            <div class="p-6 text-center">
                <p class="text-xs font-mono text-slate-400 mb-3 break-all">Kode: {{ $result['code'] }}</p>
                <p class="text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-xl p-4">
                    ⚠ {{ $result['reason'] }}
                </p>
                <p class="text-xs text-slate-500 mt-4">
                    Hubungi panitia {{ config('app.name') }} di lokasi jika Anda yakin tiket ini sah.
                </p>
            </div>
        </div>
    @endif

    <p class="text-center text-xs text-slate-400 mt-6">
        Diproses {{ now()->locale('id')->translatedFormat('d F Y · H:i') }} WIB
    </p>
</div>
@endsection
