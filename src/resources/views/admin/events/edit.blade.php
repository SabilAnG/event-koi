@extends('layouts.admin')
@section('title', 'Edit Event')

@section('content')
<div class="max-w-3xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => $event->title,
        'subtitle' => 'Edit detail event',
        'back' => route('admin.events.index'),
        'backLabel' => 'Kembali ke daftar event',
        'actions' => '<a href="'.route('admin.events.categories.index', $event).'" class="btn-ghost">🏷️ Kelola Kategori</a>',
    ])
    <div class="card p-5 sm:p-6">
        @include('admin.events._form', ['action' => route('admin.events.update', $event), 'method' => 'PUT'])
    </div>
</div>
@endsection
