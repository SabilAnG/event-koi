@php
    $statusVal = $event->status?->value ?? $event->status;
    $isOpen    = $event->isRegistrationOpen();
    $statusBadge = match ($statusVal) {
        'published' => ['Buka pendaftaran', 'bg-emerald-100 text-emerald-700'],
        'ongoing'   => ['Sedang berlangsung', 'bg-amber-100 text-amber-700 animate-pulse'],
        'finished'  => ['Selesai', 'bg-slate-100 text-slate-600'],
        'cancelled' => ['Dibatalkan', 'bg-rose-100 text-rose-700'],
        default     => ['Coming soon', 'bg-sky-100 text-sky-700'],
    };
@endphp
<a href="{{ route('events.show', $event->slug) }}" class="card-hover overflow-hidden group block">
    <div class="aspect-[16/9] relative bg-gradient-to-br from-brand-100 via-rose-50 to-amber-50 flex items-center justify-center overflow-hidden">
        @if ($event->banner)
            <img src="{{ asset('storage/'.$event->banner) }}" alt="{{ $event->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <svg class="h-16 w-16 text-brand-300 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z"/></svg>
        @endif
        <div class="absolute top-3 left-3 flex flex-col items-center justify-center h-14 w-14 rounded-xl bg-white shadow-md">
            <span class="text-[10px] uppercase font-semibold text-brand-700 leading-none">{{ optional($event->start_date)->locale('id')->translatedFormat('M') }}</span>
            <span class="text-xl font-bold text-slate-800 leading-none mt-0.5">{{ optional($event->start_date)->format('d') ?: '—' }}</span>
        </div>
        <div class="absolute top-3 right-3">
            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $statusBadge[1] }}">{{ $statusBadge[0] }}</span>
        </div>
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-slate-800 group-hover:text-brand-700 transition line-clamp-2">{{ $event->title }}</h3>
        <div class="mt-2 flex items-center gap-2 text-xs text-slate-500">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span class="truncate">{{ $event->venue?->city ?? 'TBA' }}{{ $event->venue?->province ? ', '.$event->venue->province : '' }}</span>
        </div>
        <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span>{{ optional($event->start_date)->locale('id')->translatedFormat('d M Y') }}@if($event->end_date && !$event->end_date->isSameDay($event->start_date)) – {{ $event->end_date->format('d M') }}@endif</span>
        </div>
        <div class="mt-4 flex items-center justify-between pt-3 border-t border-slate-100">
            <span class="text-sm">
                @if ($event->entry_fee > 0)
                    <span class="text-slate-500 text-xs">mulai </span>
                    <span class="font-semibold text-slate-800">Rp {{ number_format($event->entry_fee, 0, ',', '.') }}</span>
                @else
                    <span class="text-emerald-700 font-semibold text-xs">Gratis</span>
                @endif
            </span>
            <span class="text-xs text-brand-600 font-medium inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                Detail
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </span>
        </div>
    </div>
</a>
