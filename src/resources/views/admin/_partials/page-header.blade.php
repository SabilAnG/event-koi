@php /** @var string $title; @var ?string $subtitle; @var ?string $back; @var ?string $backLabel */ @endphp
<div class="space-y-3">
    @if (!empty($back))
        <a href="{{ $back }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            {{ $backLabel ?? 'Kembali' }}
        </a>
    @endif
    <div class="page-header">
        <div class="min-w-0">
            <h2 class="page-title">{{ $title }}</h2>
            @if (!empty($subtitle))
                <p class="page-subtitle">{{ $subtitle }}</p>
            @endif
        </div>
        @if (!empty($actions ?? null))
            <div class="flex flex-wrap items-center gap-2">{!! $actions !!}</div>
        @endif
    </div>
</div>
