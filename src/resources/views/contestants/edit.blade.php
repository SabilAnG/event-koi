@extends('layouts.app')
@section('title', 'Edit '.$contestant->name)

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 space-y-5">
    <div>
        <a href="{{ route('contestants.show', $contestant) }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <h1 class="page-title mt-2">Edit: {{ $contestant->name }}</h1>
    </div>

    <form method="POST" action="{{ route('contestants.update', $contestant) }}" class="card p-5 sm:p-6 space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="label">Nama Koi <span class="text-rose-500">*</span></label>
            <input name="name" class="input" required value="{{ old('name', $contestant->name) }}">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="label">Breed</label>
                <input name="breed" class="input" value="{{ old('breed', $contestant->breed) }}">
            </div>
            <div>
                <label class="label">Variety</label>
                <input name="variety" class="input" value="{{ old('variety', $contestant->variety) }}">
            </div>
            <div>
                <label class="label">Ukuran (cm)</label>
                <input name="size_cm" type="number" class="input" value="{{ old('size_cm', $contestant->size_cm) }}">
            </div>
            <div>
                <label class="label">Bloodline</label>
                <input name="bloodline" class="input" value="{{ old('bloodline', $contestant->bloodline) }}">
            </div>
        </div>
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
            <a href="{{ route('contestants.show', $contestant) }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
