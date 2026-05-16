@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800">Notifikasi</h1>
            <p class="text-sm text-slate-500 mt-1">Riwayat semua notifikasi Anda</p>
        </div>
    </div>

    @if ($notifications->isEmpty())
        <div class="card p-12 text-center">
            <svg class="h-12 w-12 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5"/></svg>
            <p class="mt-3 font-medium text-slate-700">Belum ada notifikasi</p>
            <p class="text-sm text-slate-500 mt-1">Notifikasi akan muncul saat ada update penting.</p>
        </div>
    @else
        <div class="card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach ($notifications as $n)
                    @php
                        $type = $n->data['type'] ?? 'general';
                        $icon = match ($type) {
                            'registration_approved', 'payment_verified' => ['bg-emerald-100', 'text-emerald-600', 'M9 12l2 2 4-4'],
                            'registration_rejected', 'payment_rejected' => ['bg-rose-100', 'text-rose-600', 'M6 18L18 6M6 6l12 12'],
                            'event_reminder' => ['bg-amber-100', 'text-amber-600', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                            default => ['bg-slate-100', 'text-slate-600', 'M13 16h-1v-4h-1m1-4h.01'],
                        };
                    @endphp
                    <li class="px-5 py-4 hover:bg-slate-50/60 transition {{ $n->read_at ? '' : 'bg-brand-50/30' }}">
                        <a href="{{ $n->data['url'] ?? '#' }}" class="flex items-start gap-3">
                            <span class="shrink-0 h-9 w-9 rounded-full {{ $icon[0] }} {{ $icon[1] }} flex items-center justify-center">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon[2] }}"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-slate-800">{{ $n->data['message'] ?? 'Notifikasi' }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ $n->created_at->locale('id')->diffForHumans() }}</p>
                            </div>
                            @if (! $n->read_at)
                                <span class="shrink-0 h-2 w-2 rounded-full bg-brand-500 mt-2"></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
