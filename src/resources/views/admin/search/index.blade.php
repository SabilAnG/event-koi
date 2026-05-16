@extends('layouts.admin')
@section('title', 'Hasil Pencarian')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Pencarian',
        'subtitle' => $q ? 'Hasil untuk "'.$q.'"' : 'Cari di seluruh sistem',
    ])

    <form method="GET" class="filter-bar">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari event, user, koi, invoice..." class="input pl-9" autofocus>
        </div>
        <button class="btn-primary">Cari</button>
    </form>

    @if (!$q)
        <div class="card p-10 text-center">
            <p class="text-sm text-slate-500">Masukkan kata kunci untuk mulai mencari.</p>
        </div>
    @else
        @php $totalResults = array_sum(array_map('count', $results)); @endphp

        @if ($totalResults === 0)
            @include('admin._partials.empty-state', [
                'title' => "Tidak ada hasil untuk \"{$q}\"",
                'description' => 'Coba kata kunci lain.',
            ])
        @else
            <p class="text-sm text-slate-600">Ditemukan <strong>{{ $totalResults }}</strong> hasil</p>

            @foreach ([
                'events'        => ['Event', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'bg-indigo-50 text-indigo-600'],
                'users'         => ['Pengguna', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857', 'bg-emerald-50 text-emerald-600'],
                'contestants'   => ['Kontestan', 'M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z', 'bg-rose-50 text-rose-600'],
                'registrations' => ['Pendaftaran', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2', 'bg-amber-50 text-amber-600'],
                'invoices'      => ['Invoice', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414', 'bg-sky-50 text-sky-600'],
                'venues'        => ['Venue', 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z', 'bg-purple-50 text-purple-600'],
            ] as $type => $meta)
                @if (!empty($results[$type]))
                    <div class="card overflow-hidden">
                        <div class="px-5 py-3 border-b border-slate-100 flex items-center gap-2">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg {{ $meta[2] }}">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $meta[1] }}"/></svg>
                            </span>
                            <h3 class="font-semibold text-slate-800 text-sm">{{ $meta[0] }} <span class="text-slate-400 font-normal">({{ count($results[$type]) }})</span></h3>
                        </div>
                        <ul class="divide-y divide-slate-100">
                            @foreach ($results[$type] as $item)
                                <li>
                                    <a href="{{ $item['url'] }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-slate-50/60 transition">
                                        <div class="min-w-0">
                                            <p class="font-medium text-slate-800 truncate">{{ $item['title'] }}</p>
                                            <p class="text-xs text-slate-500 truncate">{{ $item['sub'] }}</p>
                                        </div>
                                        <svg class="h-4 w-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        @endif
    @endif
</div>
@endsection
