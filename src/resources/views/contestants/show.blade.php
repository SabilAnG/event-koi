@extends('layouts.app')
@section('title', $contestant->name)

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 space-y-5">
    <a href="{{ route('contestants.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke koi saya
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 card overflow-hidden">
            <div class="aspect-[4/3] relative bg-gradient-to-br from-rose-100 via-amber-50 to-rose-50 flex items-center justify-center">
                @if($contestant->photo)
                    <img src="{{ asset('storage/'.$contestant->photo) }}" alt="{{ $contestant->name }}" class="absolute inset-0 w-full h-full object-cover">
                @else
                    <svg class="h-20 w-20 text-rose-300 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z"/></svg>
                @endif
            </div>
            <div class="p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">{{ $contestant->name }}</h1>
                        <p class="text-sm text-slate-500 mt-1">{{ $contestant->breed }}{{ $contestant->variety ? ' · '.$contestant->variety : '' }}</p>
                    </div>
                    @can('update', $contestant)
                        <div class="flex gap-1">
                            <a href="{{ route('contestants.edit', $contestant) }}" class="btn-ghost btn-sm">Edit</a>
                            @can('delete', $contestant)
                                <form method="POST" action="{{ route('contestants.destroy', $contestant) }}" onsubmit="return confirm('Hapus koi ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="btn-sm rounded-md px-3 py-1.5 text-xs font-medium text-rose-600 border border-rose-200 hover:bg-rose-50">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    @endcan
                </div>

                <dl class="mt-5 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Gender</dt><dd class="font-medium mt-1 capitalize">{{ $contestant->gender ?? '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Ukuran</dt><dd class="font-medium mt-1">{{ $contestant->size_cm ? $contestant->size_cm.' cm' : '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Bloodline</dt><dd class="font-medium mt-1">{{ $contestant->bloodline ?? '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Lahir</dt><dd class="font-medium mt-1">{{ $contestant->birth_date ? $contestant->birth_date->locale('id')->translatedFormat('M Y') : '—' }}</dd></div>
                </dl>

                @if ($contestant->description)
                    <div class="mt-5 pt-5 border-t border-slate-100">
                        <h3 class="text-xs uppercase tracking-wider text-slate-500 font-semibold mb-2">Deskripsi</h3>
                        <p class="text-sm text-slate-700 leading-relaxed">{{ $contestant->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-5">
            <div class="card p-5">
                <h2 class="font-semibold text-slate-800 flex items-center gap-2">
                    <svg class="h-4 w-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h14v3a5 5 0 11-10 0V4m10 0V4m-5 14v3m-4 0h8"/></svg>
                    Riwayat Lomba
                </h2>
                @if($contestant->histories->isEmpty())
                    <p class="text-sm text-slate-500 mt-3">Belum ada riwayat lomba.</p>
                @else
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach($contestant->histories as $h)
                            <li class="flex items-center justify-between gap-2">
                                <span class="text-slate-700 truncate">{{ optional($h->event)->title }}</span>
                                <span class="text-xs">Rank {{ $h->rank }}@if($h->award) · {{ $h->award }}@endif</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
