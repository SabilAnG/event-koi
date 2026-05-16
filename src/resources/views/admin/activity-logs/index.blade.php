@extends('layouts.admin')
@section('title', 'Activity Log')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Activity Log',
        'subtitle' => 'Audit trail seluruh perubahan data di sistem',
    ])

    <form method="GET" class="filter-bar">
        <select name="event" class="input sm:max-w-[180px]" onchange="this.form.submit()">
            <option value="">Semua event</option>
            @foreach ($eventTypes as $ev)
                <option value="{{ $ev }}" @selected(request('event') === $ev)>{{ $ev }}</option>
            @endforeach
        </select>
        <select name="log" class="input sm:max-w-[200px]" onchange="this.form.submit()">
            <option value="">Semua log</option>
            @foreach ($logNames as $log)
                <option value="{{ $log }}" @selected(request('log') === $log)>{{ $log }}</option>
            @endforeach
        </select>
        @if(request()->hasAny(['event','log','causer_id']))
            <a href="{{ route('admin.activity-logs.index') }}" class="btn-ghost">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aktor</th>
                        <th>Event</th>
                        <th>Subject</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($activities as $log)
                    @php
                        $eventColor = match ($log->event) {
                            'created' => 'badge-success',
                            'updated' => 'badge-info',
                            'deleted' => 'badge-danger',
                            default   => 'badge-neutral',
                        };
                    @endphp
                    <tr>
                        <td class="text-xs text-slate-500 whitespace-nowrap">
                            <div>{{ $log->created_at?->format('d M Y') }}</div>
                            <div class="text-slate-400">{{ $log->created_at?->format('H:i:s') }}</div>
                        </td>
                        <td>
                            @if ($log->causer)
                                <p class="font-medium text-slate-800 text-sm">{{ $log->causer->name }}</p>
                                <p class="text-xs text-slate-500">{{ $log->causer->email }}</p>
                            @else
                                <span class="text-xs text-slate-400">System</span>
                            @endif
                        </td>
                        <td><span class="{{ $eventColor }}">{{ $log->event ?? '—' }}</span></td>
                        <td>
                            <p class="text-sm text-slate-700">{{ class_basename($log->subject_type ?? '') }}</p>
                            <p class="text-xs text-slate-400 font-mono">#{{ $log->subject_id ?? '—' }}</p>
                        </td>
                        <td class="text-sm">
                            {{ $log->description }}
                            @if ($log->properties->count())
                                <details class="mt-1">
                                    <summary class="text-xs text-brand-600 cursor-pointer">+ Detail perubahan</summary>
                                    <pre class="mt-1 text-xs bg-slate-50 p-2 rounded overflow-x-auto">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                </details>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            @include('admin._partials.empty-state', ['title' => 'Tidak ada activity log', 'description' => 'Coba ubah filter.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $activities->links() }}
</div>
@endsection
