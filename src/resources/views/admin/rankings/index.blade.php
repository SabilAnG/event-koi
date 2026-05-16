@extends('layouts.admin')
@section('title', 'Ranking')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Ranking Event',
        'subtitle' => 'Hasil akhir penjurian per event',
    ])

    <form method="GET" class="filter-bar">
        <select name="event_id" class="input flex-1" onchange="this.form.submit()">
            @foreach ($events as $ev)
                <option value="{{ $ev->id }}" @selected($eventId === $ev->id)>{{ $ev->title }}</option>
            @endforeach
        </select>
        @if ($eventId)
            <a href="{{ route('admin.export.rankings', ['event_id' => $eventId]) }}" class="btn-ghost">📥 Export CSV</a>
        @endif
    </form>

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-16">Rank</th>
                        <th>Kategori</th>
                        <th>Koi</th>
                        <th>Pemilik</th>
                        <th class="text-right">Total Skor</th>
                        <th>Award</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($rankings as $r)
                    @php
                        $rank = (int) $r->rank;
                        $rankColor = match (true) {
                            $rank === 1 => 'bg-gradient-to-br from-amber-400 to-amber-600',
                            $rank === 2 => 'bg-gradient-to-br from-slate-400 to-slate-600',
                            $rank === 3 => 'bg-gradient-to-br from-orange-400 to-orange-600',
                            default     => 'bg-slate-100 text-slate-600',
                        };
                        $isMedal = $rank <= 3;
                    @endphp
                    <tr>
                        <td>
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold {{ $rankColor }} {{ $isMedal ? 'text-white shadow-sm' : '' }}">
                                {{ $rank }}
                            </span>
                        </td>
                        <td class="text-sm">{{ $r->category?->name ?? '—' }}</td>
                        <td class="font-medium text-slate-800">{{ $r->registrationItem?->contestant?->name ?? '—' }}</td>
                        <td class="text-sm">{{ $r->registrationItem?->registration?->user?->name ?? '—' }}</td>
                        <td class="text-right tabular-nums font-semibold">{{ number_format($r->total_score ?? 0, 2) }}</td>
                        <td>
                            @if ($r->award)
                                <span class="badge bg-amber-100 text-amber-700">🏆 {{ $r->award }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('admin.rankings.certificate', $r) }}" target="_blank" class="btn-ghost btn-sm" title="Cetak sertifikat">📜 Sertifikat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @include('admin._partials.empty-state', ['title' => 'Belum ada ranking', 'description' => 'Ranking akan tersedia setelah proses penjurian selesai.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
