@extends('layouts.app')
@section('title', 'Leaderboard - '.$event->title)

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8">
    @livewire('live-leaderboard', ['eventId' => $event->id])
</div>
@endsection
