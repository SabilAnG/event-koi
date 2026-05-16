@extends('layouts.admin')
@section('title', 'Settings')

@php
    $groupTitles = [
        'general'      => ['Umum',        'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5'],
        'registration' => ['Pendaftaran', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2'],
        'event'        => ['Event',       'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        'message'      => ['Pesan',       'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
    ];
@endphp

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">
    @csrf @method('PUT')

    @include('admin._partials.page-header', [
        'title' => 'Pengaturan Sistem',
        'subtitle' => 'Konfigurasi global aplikasi',
        'actions' => '<button class="btn-primary">Simpan Semua</button>',
    ])

    @foreach ($schema as $group => $fields)
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $groupTitles[$group][1] ?? '' }}"/></svg>
                </span>
                <h3 class="font-semibold text-slate-800">{{ $groupTitles[$group][0] ?? ucfirst($group) }}</h3>
            </div>
            <div class="p-5 space-y-4">
                @foreach ($fields as $key => $meta)
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 md:items-center pb-4 border-b border-slate-100 last:border-0 last:pb-0">
                        <div>
                            <label class="text-sm font-medium text-slate-700" for="set-{{ $key }}">{{ $meta['label'] }}</label>
                            @if (!empty($meta['description']))
                                <p class="text-xs text-slate-500 mt-0.5">{{ $meta['description'] }}</p>
                            @endif
                            <p class="text-[10px] font-mono text-slate-400 mt-1">{{ $key }}</p>
                        </div>
                        <div class="md:col-span-2">
                            @if ($meta['type'] === 'boolean')
                                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                                    <input type="checkbox" id="set-{{ $key }}" name="{{ $key }}" value="1" {{ $values[$key] ? 'checked' : '' }} class="rounded border-slate-300 text-brand-600 focus:ring-brand-500/30">
                                    <span class="text-slate-600">{{ $values[$key] ? 'Aktif' : 'Non-aktif' }}</span>
                                </label>
                            @elseif ($meta['type'] === 'text')
                                <textarea id="set-{{ $key }}" name="{{ $key }}" rows="3" class="input">{{ $values[$key] }}</textarea>
                            @elseif ($meta['type'] === 'number')
                                <input type="number" id="set-{{ $key }}" name="{{ $key }}" value="{{ $values[$key] }}" class="input">
                            @else
                                <input type="text" id="set-{{ $key }}" name="{{ $key }}" value="{{ $values[$key] }}" class="input">
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="flex justify-end">
        <button class="btn-primary btn-lg">💾 Simpan Semua Pengaturan</button>
    </div>
</form>
@endsection
