@extends('layouts.app')
@section('title', 'Pilih Organisasi')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8">
    <h1 class="text-2xl font-semibold mb-6">Organisasi / EO Saya</h1>

    @if($orgs->isEmpty())
        <p class="text-slate-500">Anda belum tergabung dalam organisasi manapun.</p>
    @else
        <div class="grid md:grid-cols-2 gap-4">
            @foreach($orgs as $org)
                <div class="card p-5 flex items-center justify-between">
                    <div>
                        <p class="font-semibold">{{ $org->name }}</p>
                        <p class="text-sm text-slate-500">{{ $org->city ?? '-' }} · {{ $org->pivot->role }}</p>
                    </div>
                    <form method="POST" action="{{ route('organizations.switch', $org) }}">@csrf
                        <button class="btn-primary text-sm">
                            {{ session('org_id') == $org->id ? 'Aktif' : 'Gunakan' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
