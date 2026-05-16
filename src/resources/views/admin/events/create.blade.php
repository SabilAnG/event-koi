@extends('layouts.admin')
@section('title', 'Event Baru')

@section('content')
<div class="max-w-3xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Event Baru',
        'subtitle' => 'Buat event koi show baru',
        'back' => route('admin.events.index'),
        'backLabel' => 'Kembali ke daftar event',
    ])
    <div class="card p-5 sm:p-6">
        @include('admin.events._form', ['action' => route('admin.events.store'), 'method' => 'POST', 'event' => null])
    </div>
</div>
@endsection
