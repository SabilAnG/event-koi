@extends('layouts.admin')
@section('title', 'Kategori · '.$event->title)

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Kategori Lomba',
        'subtitle' => $event->title,
        'back' => route('admin.events.edit', $event),
        'backLabel' => 'Kembali ke event',
    ])

    {{-- Form tambah --}}
    <form method="POST" action="{{ route('admin.events.categories.store', $event) }}" class="card p-5">
        @csrf
        <h3 class="font-semibold text-slate-800 mb-4">+ Tambah Kategori Baru</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="label">Nama Kategori <span class="text-rose-500">*</span></label>
                <input name="name" required class="input" placeholder="Kohaku Size 3">
            </div>
            <div>
                <label class="label">Kode</label>
                <input name="code" class="input font-mono" placeholder="KH-S3">
            </div>
            <div>
                <label class="label">Biaya (Rp) <span class="text-rose-500">*</span></label>
                <input type="number" name="fee" required class="input" min="0" step="1000" placeholder="300000">
            </div>
            <div>
                <label class="label">Range Ukuran</label>
                <input name="size_range" class="input" placeholder="25-35 cm">
            </div>
            <div>
                <label class="label">Filter Breed</label>
                <input name="breed_filter" class="input" placeholder="Kohaku">
            </div>
            <div>
                <label class="label">Quota</label>
                <input type="number" name="quota" class="input" min="0" placeholder="30">
            </div>
            <div class="md:col-span-3">
                <label class="label">Deskripsi</label>
                <input name="description" class="input" placeholder="Deskripsi singkat kategori">
            </div>
        </div>
        <div class="flex justify-end mt-4 pt-4 border-t border-slate-100">
            <button class="btn-primary">Tambah Kategori</button>
        </div>
    </form>

    {{-- List kategori --}}
    <div class="table-wrap">
        <div class="px-5 py-3 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">{{ $categories->count() }} Kategori Tersedia</h3>
        </div>
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kode</th>
                        <th>Ukuran</th>
                        <th class="text-right">Biaya</th>
                        <th class="text-right">Quota</th>
                        <th class="text-right">Pendaftar</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($categories as $cat)
                    <tr>
                        <td>
                            <p class="font-medium text-slate-800">{{ $cat->name }}</p>
                            @if($cat->description)
                                <p class="text-xs text-slate-500 truncate max-w-xs">{{ $cat->description }}</p>
                            @endif
                        </td>
                        <td class="font-mono text-xs">{{ $cat->code ?? '—' }}</td>
                        <td>{{ $cat->size_range ?? '—' }}</td>
                        <td class="text-right tabular-nums font-medium">Rp {{ number_format($cat->fee, 0, ',', '.') }}</td>
                        <td class="text-right tabular-nums">{{ $cat->quota ?? '∞' }}</td>
                        <td class="text-right tabular-nums">{{ $cat->registrationItems()->count() }}</td>
                        <td class="text-right">
                            <form method="POST" action="{{ route('admin.events.categories.destroy', [$event, $cat]) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm rounded-md px-3 py-1.5 text-xs font-medium text-rose-600 border border-rose-200 hover:bg-rose-50">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @include('admin._partials.empty-state', ['title' => 'Belum ada kategori', 'description' => 'Tambah kategori pertama agar peserta bisa daftar.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
