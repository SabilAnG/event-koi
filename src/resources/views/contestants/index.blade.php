@extends('layouts.app')
@section('title', 'Koi Saya')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800">Koi Saya</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola profil koi yang akan didaftarkan ke event</p>
        </div>
        @can('create', App\Models\Contestant::class)
            <a href="{{ route('contestants.create') }}" class="btn-primary">+ Tambah Koi</a>
        @endcan
    </div>

    @if ($contestants->isEmpty())
        <div class="card p-12 text-center">
            <div class="mx-auto h-16 w-16 rounded-full bg-rose-50 flex items-center justify-center">
                <svg class="h-8 w-8 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z"/></svg>
            </div>
            <p class="mt-4 text-base font-medium text-slate-800">Belum ada koi terdaftar</p>
            <p class="mt-1 text-sm text-slate-500 max-w-md mx-auto">Tambahkan profil koi Anda lengkap dengan foto, breed, dan ukuran agar bisa didaftarkan ke event.</p>
            @can('create', App\Models\Contestant::class)
                <a href="{{ route('contestants.create') }}" class="btn-primary mt-5 inline-flex">+ Tambah Koi Pertama</a>
            @endcan
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($contestants as $c)
                <a href="{{ route('contestants.show', $c) }}" class="card-hover overflow-hidden group">
                    <div class="aspect-square relative bg-gradient-to-br from-rose-100 via-amber-50 to-rose-50 flex items-center justify-center overflow-hidden">
                        @if ($c->photo)
                            <img src="{{ asset('storage/'.$c->photo) }}" alt="{{ $c->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <svg class="h-16 w-16 text-rose-300 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z"/></svg>
                        @endif
                        @if ($c->breed)
                            <span class="absolute top-2 right-2 badge bg-white/95 text-slate-700 backdrop-blur">{{ $c->breed }}</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-slate-800 group-hover:text-brand-700 transition truncate">{{ $c->name }}</h3>
                        <div class="mt-2 flex items-center gap-3 text-xs text-slate-500">
                            @if ($c->size_cm)
                                <span class="inline-flex items-center gap-1"><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3-3 3 3M9 6v12m12-9l-3-3-3 3m3-3v12"/></svg> {{ $c->size_cm }} cm</span>
                            @endif
                            @if ($c->gender)
                                <span class="capitalize">{{ $c->gender }}</span>
                            @endif
                        </div>
                        @if ($c->variety)
                            <p class="text-xs text-slate-400 mt-1 truncate">{{ $c->variety }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">{{ $contestants->links() }}</div>
    @endif
</div>
@endsection
