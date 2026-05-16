@extends('layouts.app')
@section('title', 'Jelajahi Event Koi')

@section('content')
<section class="bg-gradient-to-br from-slate-900 via-slate-800 to-brand-900 text-white">
    <div class="mx-auto max-w-7xl px-4 py-12">
        <p class="text-xs uppercase tracking-widest text-brand-200 font-semibold">Event</p>
        <h1 class="text-3xl md:text-4xl font-bold mt-2">Jelajahi Event Koi Show</h1>
        <p class="mt-2 text-slate-300 max-w-2xl">Temukan event terdekat, daftar online, dan ikuti kompetisi koi terbaik di Indonesia.</p>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 -mt-6">
    <div class="card p-4 sm:p-5">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input name="search" value="{{ request('search') }}" class="input pl-9" placeholder="Cari event berdasarkan nama, lokasi, atau bulan...">
            </div>
            <select name="status" class="input sm:max-w-[180px]" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach (['published' => 'Buka pendaftaran', 'ongoing' => 'Sedang berlangsung', 'finished' => 'Selesai'] as $v => $label)
                    <option value="{{ $v }}" @selected(request('status') === $v)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn-primary">Cari</button>
            @if(request('search') || request('status'))
                <a href="{{ route('events.index') }}" class="btn-ghost">Reset</a>
            @endif
        </form>
    </div>
</div>

<section class="mx-auto max-w-7xl px-4 py-10">
    <div class="flex items-center justify-between mb-5">
        <p class="text-sm text-slate-500">Menampilkan <span class="font-semibold text-slate-700">{{ $events->total() }}</span> event</p>
    </div>

    @if($events->isEmpty())
        <div class="card p-12 text-center">
            <svg class="h-12 w-12 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="mt-3 text-sm font-medium text-slate-700">Belum ada event ditemukan</p>
            <p class="mt-1 text-xs text-slate-500">Coba ubah filter pencarian atau cek kembali nanti.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($events as $event)
                @include('events._card', ['event' => $event])
            @endforeach
        </div>
        <div class="mt-8">{{ $events->links() }}</div>
    @endif
</section>
@endsection
