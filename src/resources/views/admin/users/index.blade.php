@extends('layouts.admin')
@section('title', 'Pengguna')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Pengguna',
        'subtitle' => 'Kelola akun & role pengguna sistem',
    ])

    <form method="GET" class="filter-bar">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau email..." class="input pl-9">
        </div>
        <select name="role" class="input sm:max-w-[200px]">
            <option value="">Semua role</option>
            @foreach ($roles as $r)
                <option value="{{ $r }}" @selected($role === $r)>{{ $r }}</option>
            @endforeach
        </select>
        <button class="btn-primary">Filter</button>
        @if($q || $role)
            <a href="{{ route('admin.users.index') }}" class="btn-ghost">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3 min-w-[200px]">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-white flex items-center justify-center text-xs font-semibold shrink-0">
                                    {{ \Illuminate\Support\Str::of($u->name)->substr(0,1)->upper() }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-800 truncate">{{ $u->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ $u->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                @forelse ($u->roles as $r)
                                    <span class="badge-info">{{ $r->name }}</span>
                                @empty
                                    <span class="text-xs text-slate-400">—</span>
                                @endforelse
                            </div>
                        </td>
                        <td>
                            @php $sv = $u->status?->value ?? $u->status; @endphp
                            <span class="badge {{ $sv === 'active' ? 'badge-success' : ($sv === 'pending' ? 'badge-warning' : 'badge-neutral') }}">
                                <span class="inline-block h-1.5 w-1.5 rounded-full {{ $sv === 'active' ? 'bg-emerald-500' : ($sv === 'pending' ? 'bg-amber-500' : 'bg-slate-400') }} mr-1.5"></span>
                                {{ $sv }}
                            </span>
                        </td>
                        <td class="text-xs text-slate-500 whitespace-nowrap">{{ $u->created_at?->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="text-right">
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn-ghost btn-sm">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            @include('admin._partials.empty-state', ['title' => 'Tidak ada pengguna', 'description' => 'Coba ubah filter pencarian Anda.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links() }}
</div>
@endsection
