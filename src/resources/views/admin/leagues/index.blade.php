@extends('layouts.admin')
@section('title', 'Liga')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Kelola Liga',
        'subtitle' => 'Liga & season untuk kompetisi multi-event',
        'actions' => '<a href="'.route('admin.leagues.create').'" class="btn-primary">+ Liga Baru</a>',
    ])

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Scope</th>
                        <th class="text-right">Jumlah Season</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($leagues as $l)
                    <tr>
                        <td class="font-medium text-slate-800">{{ $l->name }}</td>
                        <td><span class="badge-neutral capitalize">{{ $l->scope }}</span></td>
                        <td class="text-right tabular-nums">{{ $l->seasons->count() }}</td>
                        <td>
                            <span class="{{ $l->is_active ? 'badge-success' : 'badge-warning' }}">
                                {{ $l->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('admin.leagues.edit', $l) }}" class="btn-ghost btn-sm">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            @include('admin._partials.empty-state', ['title' => 'Belum ada liga', 'description' => 'Buat liga pertama untuk menggabungkan beberapa event menjadi satu kompetisi.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $leagues->links() }}
</div>
@endsection
