@extends('layouts.app')
@section('title', 'Panel Juri')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="text-2xl font-semibold mb-6">Event yang Saya Juri</h1>
    <div class="grid md:grid-cols-2 gap-4">
        @forelse($events as $e)
            <a href="{{ route('judge.panel', $e) }}" class="card p-5 hover:shadow-md transition">
                <p class="text-sm text-slate-500">{{ $e->start_date?->format('d M Y') }}</p>
                <h3 class="font-semibold">{{ $e->title }}</h3>
            </a>
        @empty
            <p class="text-slate-500">Tidak ada event aktif.</p>
        @endforelse
    </div>
</div>
@endsection
