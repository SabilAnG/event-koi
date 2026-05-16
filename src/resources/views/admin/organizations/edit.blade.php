@extends('layouts.admin')
@section('title', 'Edit Organisasi')

@section('content')
<div class="max-w-3xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => $organization->name,
        'subtitle' => 'Edit organisasi',
        'back' => route('admin.organizations.index'),
        'backLabel' => 'Kembali ke daftar organisasi',
    ])
    <form method="POST" action="{{ route('admin.organizations.update', $organization) }}" class="card p-5 sm:p-6 space-y-5">
        @method('PUT')
        @include('admin.organizations._form')
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.organizations.index') }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
