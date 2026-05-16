@extends('layouts.admin')
@section('title', 'Laporan')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Laporan',
        'subtitle' => 'Statistik & grafik operasional',
    ])

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="card p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-800">Pendaftaran 6 Bulan Terakhir</h3>
                <span class="badge-info">{{ array_sum($monthly) }} total</span>
            </div>
            @if (empty($monthly))
                @include('admin._partials.empty-state', ['title' => 'Belum ada data', 'description' => 'Belum ada pendaftaran dalam 6 bulan terakhir.'])
            @else
                @php $max = max($monthly ?: [1]); @endphp
                <ul class="space-y-3">
                    @foreach ($monthly as $ym => $total)
                        <li>
                            <div class="flex justify-between text-xs text-slate-600 mb-1">
                                <span class="font-medium">{{ \Carbon\Carbon::createFromFormat('Y-m', $ym)->locale('id')->translatedFormat('M Y') }}</span>
                                <span class="tabular-nums">{{ $total }}</span>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-brand-500 to-brand-700 rounded-full transition-all" style="width: {{ $max ? ($total / $max * 100) : 0 }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-800">Pendapatan 6 Bulan Terakhir</h3>
                <span class="badge-success">Rp {{ number_format(array_sum($revenueByMonth), 0, ',', '.') }}</span>
            </div>
            @if (empty($revenueByMonth))
                @include('admin._partials.empty-state', ['title' => 'Belum ada pendapatan', 'description' => 'Belum ada pembayaran lunas dalam 6 bulan terakhir.'])
            @else
                @php $max = max($revenueByMonth ?: [1]); @endphp
                <ul class="space-y-3">
                    @foreach ($revenueByMonth as $ym => $total)
                        <li>
                            <div class="flex justify-between text-xs text-slate-600 mb-1">
                                <span class="font-medium">{{ \Carbon\Carbon::createFromFormat('Y-m', $ym)->locale('id')->translatedFormat('M Y') }}</span>
                                <span class="tabular-nums">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-emerald-500 to-emerald-700 rounded-full transition-all" style="width: {{ $max ? ($total / $max * 100) : 0 }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="card p-5 sm:p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Status Pendaftaran</h3>
        @if (empty($regBreakdown))
            @include('admin._partials.empty-state', ['title' => 'Belum ada data', 'description' => 'Belum ada pendaftaran masuk.'])
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach ($regBreakdown as $st => $count)
                    @php
                        $color = match ($st) {
                            'approved'  => ['bg-emerald-50', 'text-emerald-700', 'border-emerald-200'],
                            'pending'   => ['bg-amber-50', 'text-amber-700', 'border-amber-200'],
                            'rejected'  => ['bg-rose-50', 'text-rose-700', 'border-rose-200'],
                            default     => ['bg-slate-50', 'text-slate-600', 'border-slate-200'],
                        };
                    @endphp
                    <div class="rounded-xl border {{ $color[2] }} {{ $color[0] }} p-4">
                        <p class="text-xs uppercase tracking-wider {{ $color[1] }} font-semibold">{{ $st }}</p>
                        <p class="text-2xl font-bold mt-2 text-slate-800 tabular-nums">{{ $count }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="table-wrap">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Event Terbaru</h3>
            <a href="{{ route('admin.events.index') }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">Semua →</a>
        </div>
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-right">Pendaftar</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($events as $ev)
                    @php $sv = $ev->status?->value ?? $ev->status; @endphp
                    <tr>
                        <td class="font-medium text-slate-800">{{ $ev->title }}</td>
                        <td class="text-sm text-slate-600">{{ optional($ev->start_date)->locale('id')->translatedFormat('d M Y') ?: '—' }}</td>
                        <td><span class="badge {{ $sv === 'published' ? 'badge-success' : ($sv === 'ongoing' ? 'badge-info' : 'badge-neutral') }}">{{ $sv }}</span></td>
                        <td class="text-right tabular-nums">{{ $ev->registrations_count }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
