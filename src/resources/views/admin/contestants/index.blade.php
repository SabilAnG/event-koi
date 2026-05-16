@extends('layouts.admin')
@section('title', 'Kontestan')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Kontestan',
        'subtitle' => 'Daftar semua koi yang terdaftar di sistem',
    ])

    <form method="GET" class="filter-bar">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama koi, breed, atau variety..." class="input pl-9">
        </div>
        <button class="btn-primary">Cari</button>
        @if($q)<a href="{{ route('admin.contestants.index') }}" class="btn-ghost">Reset</a>@endif
    </form>

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Koi</th>
                        <th>Breed / Variety</th>
                        <th class="text-right">Ukuran</th>
                        <th>Pemilik</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($contestants as $c)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[180px]">
                                <div class="h-9 w-9 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z"/></svg>
                                </div>
                                <p class="font-medium text-slate-800 truncate">{{ $c->name }}</p>
                            </div>
                        </td>
                        <td>
                            <div class="text-sm">{{ $c->breed ?: '—' }}</div>
                            <div class="text-xs text-slate-500">{{ $c->variety }}</div>
                        </td>
                        <td class="text-right tabular-nums">{{ $c->size_cm ? $c->size_cm.' cm' : '—' }}</td>
                        <td class="text-sm">{{ $c->owner?->name ?? '—' }}</td>
                        <td class="text-right">
                            <a href="{{ route('admin.contestants.show', $c) }}" class="btn-ghost btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            @include('admin._partials.empty-state', ['title' => 'Belum ada kontestan', 'description' => 'Kontestan akan muncul setelah peserta mendaftarkan koi mereka.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $contestants->links() }}
</div>
@endsection
