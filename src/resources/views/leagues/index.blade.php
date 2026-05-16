@extends('layouts.app')
@section('title', 'Liga & Ranking Koi')

@section('content')
<section class="bg-gradient-to-br from-slate-900 via-slate-800 to-brand-900 text-white">
    <div class="mx-auto max-w-7xl px-4 py-12">
        <p class="text-xs uppercase tracking-widest text-brand-200 font-semibold">Kompetisi Berkelanjutan</p>
        <h1 class="text-3xl md:text-4xl font-bold mt-2">Liga & Ranking Koi</h1>
        <p class="mt-2 text-slate-300 max-w-2xl">Akumulasi poin lintas event dalam satu musim. Bersaing menjadi raja koi nasional, regional, atau klub.</p>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 -mt-6">
    <div class="card p-4 sm:p-5">
        <form method="GET" class="flex flex-wrap gap-2">
            @foreach (['' => 'Semua scope', 'national' => 'Nasional', 'regional' => 'Regional', 'club' => 'Club'] as $val => $label)
                <button name="scope" value="{{ $val }}" type="submit" class="px-4 py-2 rounded-lg text-sm font-medium border transition {{ ($scope ?? '') === $val ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }}
                </button>
            @endforeach
        </form>
    </div>
</div>

<section class="mx-auto max-w-7xl px-4 py-10">
    @if ($leagues->isEmpty())
        <div class="card p-12 text-center">
            <svg class="h-12 w-12 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 4h14v3a5 5 0 11-10 0V4m10 0V4m-5 14v3m-4 0h8"/></svg>
            <p class="mt-3 text-sm font-medium text-slate-700">Belum ada liga aktif</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($leagues as $league)
                @php $season = $league->seasons->first(); @endphp
                <a href="{{ route('leagues.show', $league) }}" class="card-hover p-6 group">
                    <div class="flex items-start justify-between mb-4">
                        <span class="badge-info text-xs uppercase">{{ $league->scope }}</span>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 text-white shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h14v3a5 5 0 11-10 0V4m10 0V4m-5 14v3m-4 0h8"/></svg>
                        </span>
                    </div>
                    <h3 class="font-semibold text-slate-800 text-lg group-hover:text-brand-700 transition">{{ $league->name }}</h3>
                    @if ($league->description)
                        <p class="text-sm text-slate-500 mt-2 line-clamp-2">{{ $league->description }}</p>
                    @endif
                    @if($season)
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>Season <strong class="text-slate-700">{{ $season->name }}</strong></span>
                            <span>{{ $season->starts_on?->locale('id')->translatedFormat('M Y') }} – {{ $season->ends_on?->locale('id')->translatedFormat('M Y') ?: 'sekarang' }}</span>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 mt-4">Belum ada season aktif</p>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection
