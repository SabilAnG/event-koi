@extends('layouts.admin')
@section('title', 'Event')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Kelola Event',
        'subtitle' => 'Semua event koi show yang Anda buat',
        'actions' => '<a href="'.route('admin.events.create').'" class="btn-primary">+ Event Baru</a>',
    ])

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($events as $e)
                    @php
                        $statusVal = $e->status?->value ?? $e->status;
                        $badge = match ($statusVal) {
                            'published' => 'badge-success',
                            'ongoing'   => 'badge-info',
                            'finished'  => 'badge-neutral',
                            'cancelled' => 'badge-danger',
                            default     => 'badge-warning',
                        };
                    @endphp
                    <tr>
                        <td>
                            <div class="min-w-[220px]">
                                <p class="font-medium text-slate-800">{{ $e->title }}</p>
                                <p class="text-xs text-slate-500 truncate max-w-md">{{ $e->slug }}</p>
                            </div>
                        </td>
                        <td>
                            @if ($e->start_date)
                                <div class="text-sm text-slate-700">{{ $e->start_date->locale('id')->translatedFormat('d M Y') }}</div>
                                @if ($e->end_date && !$e->start_date->isSameDay($e->end_date))
                                    <div class="text-xs text-slate-500">s/d {{ $e->end_date->locale('id')->translatedFormat('d M Y') }}</div>
                                @endif
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td><span class="{{ $badge }}">{{ $statusVal }}</span></td>
                        <td class="text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ route('admin.events.edit', $e) }}" class="btn-ghost btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.events.destroy', $e) }}" class="inline" onsubmit="return confirm('Hapus event ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-sm rounded-md px-3 py-1.5 text-xs font-medium text-rose-600 border border-rose-200 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            @include('admin._partials.empty-state', ['title' => 'Belum ada event', 'description' => 'Buat event koi show pertama Anda untuk mulai menerima pendaftaran.'])
                            <div class="text-center pb-5"><a href="{{ route('admin.events.create') }}" class="btn-primary btn-sm">+ Event Baru</a></div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $events->links() }}
</div>
@endsection
