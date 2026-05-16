@extends('layouts.admin')
@section('title', 'Venue')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Venue',
        'subtitle' => 'Lokasi penyelenggaraan event',
        'actions' => '<a href="'.route('admin.venues.create').'" class="btn-primary">+ Venue Baru</a>',
    ])

    <form method="GET" class="filter-bar">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, kota, atau provinsi..." class="input pl-9">
        </div>
        <button class="btn-primary">Cari</button>
        @if($q)<a href="{{ route('admin.venues.index') }}" class="btn-ghost">Reset</a>@endif
    </form>

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Venue</th>
                        <th>Kota</th>
                        <th>Provinsi</th>
                        <th class="text-right">Kapasitas</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($venues as $v)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[200px]">
                                <div class="h-9 w-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-800 truncate">{{ $v->name }}</p>
                                    @if($v->address)
                                        <p class="text-xs text-slate-500 truncate">{{ $v->address }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $v->city ?: '—' }}</td>
                        <td>{{ $v->province ?: '—' }}</td>
                        <td class="text-right tabular-nums">{{ $v->capacity ? number_format($v->capacity) : '—' }}</td>
                        <td class="text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ route('admin.venues.edit', $v) }}" class="btn-ghost btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.venues.destroy', $v) }}" class="inline" onsubmit="return confirm('Hapus venue ini? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button class="btn-sm rounded-md px-3 py-1.5 text-xs font-medium text-rose-600 border border-rose-200 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            @include('admin._partials.empty-state', ['title' => 'Belum ada venue', 'description' => 'Tambah venue pertama untuk mulai menjadwalkan event.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $venues->links() }}
</div>
@endsection
