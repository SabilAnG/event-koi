@extends('layouts.admin')
@section('title', 'Pembayaran')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Pembayaran',
        'subtitle' => 'Riwayat transaksi pembayaran',
    ])

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Referensi</th>
                        <th>Pengguna</th>
                        <th>Metode</th>
                        <th class="text-right">Nominal</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($payments as $p)
                    @php $sv = $p->status?->value ?? $p->status; @endphp
                    <tr>
                        <td class="font-mono text-xs text-slate-600">{{ $p->reference ?: $p->provider_transaction_id ?: '—' }}</td>
                        <td>
                            <p class="font-medium text-slate-800 text-sm">{{ $p->invoice?->user?->name ?? '—' }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $p->invoice?->user?->email }}</p>
                        </td>
                        <td>{{ $p->method?->name ?? '—' }}</td>
                        <td class="text-right tabular-nums font-medium">Rp {{ number_format($p->amount ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $sv === 'success' ? 'badge-success' : ($sv === 'pending' ? 'badge-warning' : ($sv === 'failed' ? 'badge-danger' : 'badge-neutral')) }}">{{ $sv }}</span>
                        </td>
                        <td class="text-xs text-slate-500 whitespace-nowrap">{{ optional($p->created_at)->locale('id')->translatedFormat('d M Y · H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            @include('admin._partials.empty-state', ['title' => 'Belum ada pembayaran', 'description' => 'Transaksi pembayaran akan muncul di sini.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $payments->links() }}
</div>
@endsection
