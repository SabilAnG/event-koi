@extends('layouts.app')
@section('title', 'Panel Juri - '.$event->title)

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">
    <h1 class="text-2xl font-semibold mb-1">{{ $event->title }}</h1>
    <p class="text-slate-500 mb-6">Total kontestan: {{ $items->count() }}</p>

    @foreach($items as $item)
        <div class="card p-5 mb-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold">{{ optional($item->contestant)->name }}
                        <span class="text-slate-500 text-sm">· {{ optional($item->eventCategory)->name }}</span>
                    </p>
                    <p class="text-xs text-slate-500">Queue: {{ $item->queue_number ?? '-' }}</p>
                </div>
                <div class="text-right text-sm">
                    <span class="text-slate-500">Score saya:</span>
                    <span class="font-semibold">{{ $item->scores->sum('score') }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('judge.store', $event) }}" class="mt-3 grid md:grid-cols-4 gap-2 items-end">
                @csrf
                <input type="hidden" name="registration_item_id" value="{{ $item->id }}">
                <div>
                    <label class="label">Kriteria</label>
                    <select name="score_category_id" class="input">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} (max {{ $cat->max_score }}, w{{ $cat->weight }})</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="label">Score</label><input name="score" type="number" min="0" max="100" step="0.01" class="input" required></div>
                <div><label class="label">Catatan</label><input name="notes" class="input"></div>
                <button class="btn-primary">Simpan</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
