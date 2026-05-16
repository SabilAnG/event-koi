@extends('layouts.admin')
@section('title', 'Organisasi')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Organisasi',
        'subtitle' => 'Daftar event organizer di platform',
        'actions' => '<a href="'.route('admin.organizations.create').'" class="btn-primary">+ Organisasi Baru</a>',
    ])

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Organisasi</th>
                        <th>Kontak</th>
                        <th>Kota</th>
                        <th class="text-right">Event</th>
                        <th class="text-right">User</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($organizations as $o)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[180px]">
                                <div class="h-9 w-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16M5 21h14"/></svg>
                                </div>
                                <p class="font-medium text-slate-800 truncate">{{ $o->name }}</p>
                            </div>
                        </td>
                        <td>
                            <p class="text-sm text-slate-700">{{ $o->contact_email ?: '—' }}</p>
                            @if($o->contact_phone)
                                <p class="text-xs text-slate-500">{{ $o->contact_phone }}</p>
                            @endif
                        </td>
                        <td>{{ $o->city ?: '—' }}</td>
                        <td class="text-right tabular-nums">{{ $o->events_count }}</td>
                        <td class="text-right tabular-nums">{{ $o->users_count }}</td>
                        <td>
                            <span class="badge {{ $o->is_active ? 'badge-success' : 'badge-neutral' }}">
                                {{ $o->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('admin.organizations.edit', $o) }}" class="btn-ghost btn-sm">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @include('admin._partials.empty-state', ['title' => 'Belum ada organisasi', 'description' => 'Tambah organisasi pertama untuk multi-tenant setup.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $organizations->links() }}
</div>
@endsection
