@extends('layouts.app')
@section('title', 'Verifikasi Dokumen')

@section('content')
<div class="mx-auto max-w-xl px-4 py-10">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Verifikasi Keaslian Dokumen</h1>
        <p class="text-sm text-slate-500 mt-1">Cek apakah dokumen {{ config('app.name') }} ini asli</p>
    </div>

    @if ($result['valid'])
        <div class="card overflow-hidden">
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 text-white p-6 text-center">
                <div class="mx-auto h-16 w-16 rounded-full bg-white/20 flex items-center justify-center">
                    <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 class="text-xl font-bold mt-3">✓ DOKUMEN ASLI</h2>
                <p class="text-sm text-emerald-100 mt-1">{{ $result['data']['judul'] ?? 'Dokumen' }} terverifikasi sah</p>
            </div>
            <div class="p-6">
                <p class="text-xs font-mono text-slate-400 mb-4 break-all">Kode: {{ $result['code'] }}</p>
                <dl class="space-y-3">
                    @foreach ($result['data'] as $k => $v)
                        @continue($k === 'judul')
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-2">
                            <dt class="text-sm text-slate-500 capitalize">{{ str_replace('_', ' ', $k) }}</dt>
                            <dd class="text-sm font-medium text-slate-800 text-right">{{ $v ?: '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
                <div class="mt-5 rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-xs text-emerald-700">
                    🔒 Dokumen ini ditandatangani secara digital oleh sistem {{ config('app.name') }} dan tidak dapat dipalsukan.
                </div>
            </div>
        </div>
    @else
        <div class="card overflow-hidden">
            <div class="bg-gradient-to-br from-rose-500 to-rose-700 text-white p-6 text-center">
                <div class="mx-auto h-16 w-16 rounded-full bg-white/20 flex items-center justify-center">
                    <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <h2 class="text-xl font-bold mt-3">✕ TIDAK VALID</h2>
                <p class="text-sm text-rose-100 mt-1">Dokumen tidak dapat diverifikasi</p>
            </div>
            <div class="p-6 text-center">
                <p class="text-xs font-mono text-slate-400 mb-3 break-all">Kode: {{ $result['code'] }}</p>
                <p class="text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-lg p-4">
                    ⚠ {{ $result['reason'] }}
                </p>
                <p class="text-xs text-slate-500 mt-4">
                    Jika Anda yakin dokumen ini seharusnya valid, hubungi panitia {{ config('app.name') }}.
                </p>
            </div>
        </div>
    @endif

    <p class="text-center text-xs text-slate-400 mt-6">
        Diverifikasi pada {{ now()->locale('id')->translatedFormat('d F Y · H:i') }} WIB
    </p>
</div>
@endsection
