<div class="space-y-5" wire:poll.5s>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">{{ $event?->title }}</h2>
            <p class="text-sm text-slate-500">Klasemen langsung — diperbarui otomatis</p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20 px-3 py-1 text-xs font-semibold">
            <span class="relative flex h-2 w-2">
                <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75 animate-ping"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
            </span>
            LIVE
        </span>
    </div>

    @forelse($this->rankings as $categoryId => $rows)
        <div class="card overflow-hidden reveal">
            <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/60">
                <h3 class="font-semibold text-slate-800">{{ optional($rows->first()->category)->name ?? 'Umum' }}</h3>
            </div>
            <div class="table-scroll overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-16">Rank</th>
                            <th>Kontestan</th>
                            <th class="text-right">Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $r)
                            @php $rank = (int) $r->rank; $medal = match($rank){1=>'🥇',2=>'🥈',3=>'🥉',default=>null}; @endphp
                            <tr @class(['bg-amber-50/40' => $rank <= 3])>
                                <td class="font-bold text-slate-700">
                                    <span class="inline-flex items-center gap-1">
                                        @if($medal)<span class="text-lg leading-none">{{ $medal }}</span>@else#{{ $rank }}@endif
                                    </span>
                                </td>
                                <td>
                                    <span class="font-medium text-slate-800">{{ optional($r->registrationItem->contestant)->name ?? '-' }}</span>
                                    @if($r->award)
                                        <span class="badge-warning ml-1.5">{{ $r->award }}</span>
                                    @endif
                                </td>
                                <td class="text-right font-bold tabular-nums text-slate-900">{{ number_format($r->total_score, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card p-10 text-center">
            <p class="text-sm font-medium text-slate-700">Belum ada skor masuk</p>
            <p class="text-xs text-slate-500 mt-1">Klasemen akan muncul otomatis begitu juri mulai menilai.</p>
        </div>
    @endforelse

    <p class="text-center text-xs text-slate-400">
        Pembaruan otomatis tiap 5 detik · terakhir {{ now()->locale('id')->translatedFormat('H:i:s') }} WIB
    </p>
</div>
