@extends('layouts.admin')
@section('title', 'Liga Baru')

@section('content')
<div class="max-w-2xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Liga Baru',
        'subtitle' => 'Buat liga untuk multi-event championship',
        'back' => route('admin.leagues.index'),
        'backLabel' => 'Kembali ke daftar liga',
    ])
    <form method="POST" action="{{ route('admin.leagues.store') }}" class="card p-5 sm:p-6 space-y-5">
        @csrf
        <div>
            <label class="label">Nama Liga <span class="text-rose-500">*</span></label>
            <input name="name" required class="input" placeholder="Contoh: Liga Jawa Tengah 2026">
        </div>
        <div>
            <label class="label">Scope</label>
            <select name="scope" class="input">
                <option value="national">Nasional</option>
                <option value="regional">Regional</option>
                <option value="club">Club</option>
            </select>
        </div>
        <div>
            <label class="label">Deskripsi</label>
            <textarea name="description" rows="3" class="input" placeholder="Deskripsi singkat tentang liga..."></textarea>
        </div>
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.leagues.index') }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan Liga</button>
        </div>
    </form>
</div>
@endsection
