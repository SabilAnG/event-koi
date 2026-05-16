@extends('layouts.admin')
@section('title', 'Rekening Bank')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Rekening Bank Tujuan',
        'subtitle' => 'Rekening yang ditampilkan ke peserta untuk transfer manual',
        'actions' => '<a href="'.route('admin.bank-accounts.create').'" class="btn-primary">+ Rekening Baru</a>',
    ])

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Bank</th>
                        <th>Nomor Rekening</th>
                        <th>Atas Nama</th>
                        <th>Cabang</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($accounts as $a)
                    <tr>
                        <td class="font-medium text-slate-800">{{ $a->bank_name }}</td>
                        <td class="font-mono">{{ $a->account_number }}</td>
                        <td>{{ $a->account_holder }}</td>
                        <td>{{ $a->branch ?: '—' }}</td>
                        <td class="tabular-nums">{{ $a->sort_order }}</td>
                        <td>
                            <span class="badge {{ $a->is_active ? 'badge-success' : 'badge-neutral' }}">
                                {{ $a->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ route('admin.bank-accounts.edit', $a) }}" class="btn-ghost btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.bank-accounts.destroy', $a) }}" class="inline" onsubmit="return confirm('Hapus rekening ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-sm rounded-md px-3 py-1.5 text-xs font-medium text-rose-600 border border-rose-200 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @include('admin._partials.empty-state', [
                                'title' => 'Belum ada rekening bank',
                                'description' => 'Tambah rekening tujuan agar peserta bisa transfer manual.',
                            ])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $accounts->links() }}
</div>
@endsection
