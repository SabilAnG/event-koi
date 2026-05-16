@extends('layouts.admin')
@section('title', $contestant->name)

@section('content')
<div class="max-w-4xl space-y-5">
    @include('admin._partials.page-header', [
        'title' => $contestant->name,
        'subtitle' => 'Detail kontestan koi',
        'back' => route('admin.contestants.index'),
        'backLabel' => 'Kembali ke daftar kontestan',
    ])

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 card p-5 sm:p-6">
            <h3 class="font-semibold text-slate-800 mb-4">Informasi Koi</h3>
            <dl class="grid grid-cols-2 gap-5 text-sm">
                <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Breed</dt><dd class="font-medium mt-1">{{ $contestant->breed ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Variety</dt><dd class="font-medium mt-1">{{ $contestant->variety ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Bloodline</dt><dd class="font-medium mt-1">{{ $contestant->bloodline ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Gender</dt><dd class="font-medium mt-1 capitalize">{{ $contestant->gender ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Ukuran</dt><dd class="font-medium mt-1">{{ $contestant->size_cm ? $contestant->size_cm.' cm' : '—' }}</dd></div>
                <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Tanggal Lahir</dt><dd class="font-medium mt-1">{{ optional($contestant->birth_date)->locale('id')->translatedFormat('d M Y') ?? '—' }}</dd></div>
            </dl>

            @if ($contestant->description)
                <div class="mt-5 pt-5 border-t border-slate-100">
                    <h4 class="text-xs text-slate-500 uppercase tracking-wider mb-2">Deskripsi</h4>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $contestant->description }}</p>
                </div>
            @endif
        </div>

        <div class="card p-5">
            <h3 class="font-semibold text-slate-800 mb-4">Pemilik</h3>
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-white flex items-center justify-center font-semibold shrink-0">
                    {{ \Illuminate\Support\Str::of($contestant->owner?->name ?? '?')->substr(0,1)->upper() }}
                </div>
                <div class="min-w-0">
                    <p class="font-medium text-slate-800 truncate">{{ $contestant->owner?->name ?? '—' }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ $contestant->owner?->email ?? '—' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
