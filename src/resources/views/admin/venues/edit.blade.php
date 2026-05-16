@extends('layouts.admin')
@section('title', 'Edit Venue')

@section('content')
<div class="max-w-3xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => $venue->name,
        'subtitle' => 'Edit detail venue',
        'back' => route('admin.venues.index'),
        'backLabel' => 'Kembali ke daftar venue',
    ])
    <form method="POST" action="{{ route('admin.venues.update', $venue) }}" class="card p-5 sm:p-6 space-y-5">
        @method('PUT')
        @include('admin.venues._form')
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.venues.index') }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
