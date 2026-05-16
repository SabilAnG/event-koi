@extends('layouts.admin')
@section('title', 'Invoice')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Invoice',
        'subtitle' => 'Daftar tagihan pendaftaran',
        'actions' => '<a href="'.route('admin.export.invoices').'" class="btn-ghost">📥 Export CSV</a>',
    ])

    <form method="GET" class="filter-bar">
        <select name="status" class="input sm:max-w-[220px]" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach ($statuses as $s)
                <option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->value }}</option>
            @endforeach
        </select>
        @if($status)<a href="{{ route('admin.invoices.index') }}" class="btn-ghost">Reset</a>@endif
    </form>

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Pengguna</th>
                        <th>Event</th>
                        <th class="text-right">Total</th>
                        <th>Status</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($invoices as $inv)
                    <tr>
                        <td class="font-mono text-xs text-slate-600">{{ $inv->number }}</td>
                        <td>
                            <p class="font-medium text-slate-800 text-sm">{{ $inv->user?->name ?? '—' }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $inv->user?->email }}</p>
                        </td>
                        <td class="text-sm">{{ $inv->registration?->event?->title ?? '—' }}</td>
                        <td class="text-right tabular-nums font-medium">Rp {{ number_format($inv->total ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $inv->status === 'paid' ? 'badge-success' : ($inv->status === 'unpaid' ? 'badge-warning' : ($inv->status === 'expired' ? 'badge-danger' : 'badge-neutral')) }}">{{ $inv->status }}</span>
                        </td>
                        <td class="text-xs text-slate-500 whitespace-nowrap">{{ optional($inv->due_date)->locale('id')->translatedFormat('d M Y') ?: '—' }}</td>
                        <td class="text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ route('invoices.show', $inv) }}" class="btn-ghost btn-sm">Detail</a>
                                @if ($inv->status !== 'paid')
                                    <form method="POST" action="{{ route('admin.invoices.markPaid', $inv) }}" class="inline" onsubmit="return confirm('Tandai invoice ini lunas?')">
                                        @csrf
                                        <button class="btn-sm rounded-md px-3 py-1.5 text-xs font-medium text-emerald-700 border border-emerald-200 hover:bg-emerald-50">Lunaskan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @include('admin._partials.empty-state', ['title' => 'Belum ada invoice', 'description' => 'Invoice akan dibuat otomatis saat pendaftaran event.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $invoices->links() }}
</div>
@endsection
