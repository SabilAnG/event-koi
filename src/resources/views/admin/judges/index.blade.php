@extends('layouts.admin')
@section('title', 'Juri')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Juri',
        'subtitle' => 'Kelola juri dan penugasan event',
    ])

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
        <div class="xl:col-span-2 space-y-3">
            @forelse ($judges as $j)
                <div class="card p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="h-11 w-11 rounded-full bg-gradient-to-br from-amber-500 to-amber-700 text-white flex items-center justify-center font-semibold shrink-0">
                                {{ \Illuminate\Support\Str::of($j->user?->name ?? '?')->substr(0,1)->upper() }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-800">{{ $j->user?->name }}</p>
                                <p class="text-xs text-slate-500">{{ $j->specialization ?: 'Tidak ada spesialisasi' }}</p>
                                @if($j->license_number)
                                    <p class="text-xs text-slate-400 mt-1">Lisensi: <span class="font-mono">{{ $j->license_number }}</span></p>
                                @endif
                            </div>
                        </div>

                        <details class="relative">
                            <summary class="btn-ghost btn-sm cursor-pointer list-none">+ Tugaskan</summary>
                            <form method="POST" action="{{ route('admin.judges.assign', $j) }}" class="absolute right-0 z-10 mt-2 w-72 card p-3 space-y-2 shadow-lg">
                                @csrf
                                <select name="event_id" class="input input-sm" required>
                                    <option value="">Pilih event...</option>
                                    @foreach ($events as $ev)
                                        <option value="{{ $ev->id }}">{{ $ev->title }}</option>
                                    @endforeach
                                </select>
                                <select name="role" class="input input-sm">
                                    <option value="judge">Juri</option>
                                    <option value="head_judge">Head Judge</option>
                                    <option value="assistant">Asisten</option>
                                </select>
                                <button class="btn-primary btn-sm w-full">Simpan Penugasan</button>
                            </form>
                        </details>
                    </div>

                    @if ($j->assignments->isNotEmpty())
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Penugasan Aktif</p>
                            <ul class="flex flex-wrap gap-2">
                                @foreach ($j->assignments as $a)
                                    <li class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs">
                                        <span class="font-medium text-slate-700 truncate max-w-[160px]">{{ $a->event?->title }}</span>
                                        <span class="badge-info text-[10px] !px-1.5 !py-0">{{ $a->role }}</span>
                                        <form method="POST" action="{{ route('admin.judges.assignment.destroy', $a) }}" onsubmit="return confirm('Hapus penugasan?')">
                                            @csrf @method('DELETE')
                                            <button class="text-rose-500 hover:text-rose-700" aria-label="Hapus">×</button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @empty
                <div class="card">
                    @include('admin._partials.empty-state', ['title' => 'Belum ada juri', 'description' => 'Tambah profil juri dari pengguna yang memiliki role judge.'])
                </div>
            @endforelse

            <div>{{ $judges->links() }}</div>
        </div>

        <div class="card p-5 h-fit xl:sticky xl:top-20">
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </span>
                <h3 class="font-semibold text-slate-800">Tambah Juri</h3>
            </div>
            <p class="help-text mb-4">Pilih pengguna dengan role <span class="kbd">judge</span> untuk dijadikan profil juri.</p>
            <form method="POST" action="{{ route('admin.judges.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="label">Pengguna</label>
                    <select name="user_id" class="input" required>
                        <option value="">Pilih pengguna...</option>
                        @foreach ($candidates as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} — {{ $u->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Spesialisasi</label>
                    <input name="specialization" class="input" placeholder="All Variety, Kohaku...">
                </div>
                <div>
                    <label class="label">Nomor Lisensi</label>
                    <input name="license_number" class="input" placeholder="JG-001">
                </div>
                <button class="btn-primary w-full">Simpan Juri</button>
            </form>
        </div>
    </div>
</div>
@endsection
