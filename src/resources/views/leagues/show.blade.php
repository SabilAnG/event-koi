@extends('layouts.app')
@section('title', $league->name)

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="badge-info text-xs uppercase">{{ $league->scope }}</span>
            <h1 class="text-3xl font-semibold">{{ $league->name }}</h1>
            @if($league->description)
                <p class="text-slate-500 mt-1">{{ $league->description }}</p>
            @endif
        </div>

        @if($league->seasons->isNotEmpty())
            <form method="GET" class="flex gap-2">
                <select name="season" class="input" onchange="this.form.submit()">
                    @foreach($league->seasons as $s)
                        <option value="{{ $s->id }}" @selected($season?->id === $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @if(! $season)
        <div class="card p-6 text-center text-slate-500">Belum ada season untuk liga ini.</div>
    @else
        <div class="grid md:grid-cols-3 gap-4">
            <div class="card p-5">
                <p class="text-slate-500 text-sm">Total Kontestan</p>
                <p class="text-3xl font-bold mt-1">{{ $rankings?->total() ?? 0 }}</p>
            </div>
            <div class="card p-5">
                <p class="text-slate-500 text-sm">Event Berkontribusi</p>
                <p class="text-3xl font-bold mt-1">{{ $topEvents->count() }}</p>
            </div>
            <div class="card p-5">
                <p class="text-slate-500 text-sm">Periode</p>
                <p class="text-base font-semibold mt-1">{{ $season->starts_on?->format('M Y') }} – {{ $season->ends_on?->format('M Y') ?: 'sekarang' }}</p>
            </div>
        </div>

        @if($topEvents->isNotEmpty())
            <div class="card p-5">
                <h2 class="text-lg font-semibold mb-3">Top Event Kontributor Poin</h2>
                <table class="w-full text-sm">
                    <thead class="text-slate-500 text-left">
                        <tr><th class="py-2">Event</th><th>Kontestan</th><th class="text-right">Total Poin</th></tr>
                    </thead>
                    <tbody>
                        @foreach($topEvents as $row)
                            <tr class="border-t border-slate-100">
                                <td class="py-2">{{ optional($row['event'])->title }}</td>
                                <td>{{ $row['items'] }}</td>
                                <td class="text-right font-semibold">{{ number_format($row['points'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="card overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3 border-b border-slate-100">
                <h2 class="text-lg font-semibold">Klasemen {{ $season->name }}</h2>
                <span class="text-sm text-slate-500">{{ $rankings?->total() ?? 0 }} peserta</span>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600 text-left">
                    <tr>
                        <th class="px-5 py-3 w-16">Rank</th>
                        <th>Kontestan</th>
                        <th>Pemilik</th>
                        <th class="text-right pr-5">Poin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rankings ?? [] as $r)
                        @php
                            $medal = match ((int) $r->rank) {
                                1 => '🥇', 2 => '🥈', 3 => '🥉', default => null,
                            };
                        @endphp
                        <tr class="border-t border-slate-100 {{ (int) $r->rank <= 3 ? 'bg-amber-50/40' : '' }}">
                            <td class="px-5 py-3 font-semibold">
                                {{ $medal }} {{ $r->rank }}
                            </td>
                            <td class="font-medium">{{ optional($r->contestant)->name }}</td>
                            <td class="text-slate-500">{{ optional(optional($r->contestant)->owner)->name }}</td>
                            <td class="text-right pr-5 font-semibold">{{ number_format($r->total_points, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-6 text-slate-500" colspan="4">Belum ada poin tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-5 py-3 border-t border-slate-100">{{ $rankings?->links() }}</div>
        </div>
    @endif
</div>
@endsection
