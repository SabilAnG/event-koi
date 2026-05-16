@extends('layouts.admin')
@section('title', 'Edit Liga')

@section('content')
<div class="max-w-4xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => $league->name,
        'subtitle' => 'Kelola detail liga & season',
        'back' => route('admin.leagues.index'),
        'backLabel' => 'Kembali ke daftar liga',
    ])

    <div class="card p-5 sm:p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Detail Liga</h3>
        <form method="POST" action="{{ route('admin.leagues.update', $league) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="label">Nama Liga</label>
                <input name="name" required class="input" value="{{ old('name', $league->name) }}">
            </div>
            <div>
                <label class="label">Deskripsi</label>
                <textarea name="description" rows="3" class="input">{{ old('description', $league->description) }}</textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked($league->is_active) class="rounded border-slate-300 text-brand-600 focus:ring-brand-500/30">
                <span>Liga aktif</span>
            </label>
            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <div class="card p-5 sm:p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Seasons</h3>

        <form method="POST" action="{{ route('admin.leagues.seasons.store', $league) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end p-4 rounded-xl bg-slate-50 border border-slate-200 mb-5">
            @csrf
            <div>
                <label class="label">Nama Season</label>
                <input name="name" required class="input" placeholder="2026">
            </div>
            <div>
                <label class="label">Mulai</label>
                <input name="starts_on" type="date" class="input">
            </div>
            <div>
                <label class="label">Selesai</label>
                <input name="ends_on" type="date" class="input">
            </div>
            <button class="btn-primary">+ Tambah Season</button>
        </form>

        @forelse($league->seasons as $season)
            <div class="border border-slate-200 rounded-xl p-4 mb-3 last:mb-0">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $season->name }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $season->starts_on?->locale('id')->translatedFormat('d M Y') }} – {{ $season->ends_on?->locale('id')->translatedFormat('d M Y') ?: 'sekarang' }}
                        </p>
                    </div>
                    <span class="badge-info capitalize">{{ $season->status }}</span>
                </div>

                <form method="POST" action="{{ route('admin.leagues.seasons.events.attach', $season) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end mt-4 p-3 rounded-lg bg-slate-50">
                    @csrf
                    <div class="sm:col-span-2">
                        <label class="label">Event</label>
                        <select name="event_id" class="input">
                            @foreach(\App\Models\Event::orderByDesc('start_date')->limit(40)->get() as $ev)
                                <option value="{{ $ev->id }}">{{ $ev->title }} · {{ optional($ev->start_date)->locale('id')->translatedFormat('M Y') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">Bobot</label>
                        <input name="weight" type="number" step="0.01" value="1.00" class="input">
                    </div>
                    <button class="btn-ghost">+ Tambah event</button>
                </form>

                @if($season->events->isNotEmpty())
                    <ul class="mt-3 text-sm divide-y divide-slate-100">
                        @foreach($season->events as $le)
                            <li class="py-2 flex items-center justify-between gap-2">
                                <span class="min-w-0 truncate">
                                    <span class="text-slate-700">{{ optional($le->event)->title }}</span>
                                    <span class="text-slate-500 text-xs ml-2">w{{ $le->weight }}</span>
                                </span>
                                <form method="POST" action="{{ route('admin.leagues.seasons.events.sync', [$season, $le->event_id]) }}">
                                    @csrf
                                    <button class="text-brand-600 text-xs hover:underline">Hitung ulang poin</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @empty
            @include('admin._partials.empty-state', ['title' => 'Belum ada season', 'description' => 'Tambah season pertama untuk mulai mengelola event di liga ini.'])
        @endforelse
    </div>
</div>
@endsection
