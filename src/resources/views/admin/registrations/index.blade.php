@extends('layouts.admin')
@section('title', 'Persetujuan Pendaftaran')

@section('content')
<div class="space-y-5" x-data="{
        selected: [],
        toggle(id, checked) { checked ? this.selected.push(id) : (this.selected = this.selected.filter(v => v !== id)); },
        toggleAll(checked) {
            this.selected = [];
            document.querySelectorAll('.row-check').forEach(c => {
                c.checked = checked;
                if (checked) this.selected.push(c.value);
            });
        }
     }">
    @include('admin._partials.page-header', [
        'title' => 'Pendaftaran',
        'subtitle' => 'Verifikasi & persetujuan pendaftaran event',
        'actions' => '<a href="'.route('admin.export.registrations').'" class="btn-ghost">📥 Export CSV</a>',
    ])

    {{-- Bulk action bar --}}
    <form method="POST" action="{{ route('admin.registrations.bulkApprove') }}"
          onsubmit="return confirm('Setujui ' + document.querySelectorAll('.row-check:checked').length + ' pendaftaran sekaligus?')"
          x-show="selected.length > 0" x-cloak
          class="card p-3 flex items-center justify-between gap-3 bg-amber-50 border-amber-200">
        @csrf
        <template x-for="id in selected" :key="id">
            <input type="hidden" name="ids[]" :value="id">
        </template>
        <p class="text-sm text-amber-800 font-medium">
            <span x-text="selected.length"></span> pendaftaran dipilih
        </p>
        <button type="submit" class="btn-success btn-sm">✓ Approve Terpilih</button>
    </form>

    <div class="table-wrap">
        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-10"><input type="checkbox" @change="toggleAll($event.target.checked)" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500/30"></th>
                        <th>Invoice</th>
                        <th>Peserta</th>
                        <th>Event</th>
                        <th class="text-right">Total</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($registrations as $r)
                    <tr>
                        <td>
                            <input type="checkbox" value="{{ $r->id }}" class="row-check rounded border-slate-300 text-brand-600 focus:ring-brand-500/30"
                                   @change="toggle($event.target.value, $event.target.checked)">
                        </td>
                        <td class="font-mono text-xs text-slate-600">{{ $r->invoice_number }}</td>
                        <td>
                            <div class="flex items-center gap-3 min-w-[180px]">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-slate-400 to-slate-600 text-white flex items-center justify-center text-xs font-semibold shrink-0">
                                    {{ \Illuminate\Support\Str::of($r->user?->name ?? '?')->substr(0,1)->upper() }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-800 truncate text-sm">{{ $r->user?->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ $r->user?->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-sm">{{ $r->event?->title }}</td>
                        <td class="text-right tabular-nums font-medium">Rp {{ number_format($r->total_amount, 0, ',', '.') }}</td>
                        <td class="text-right">
                            <div class="inline-flex gap-1">
                                <form method="POST" action="{{ route('admin.registrations.approve', $r) }}" class="inline">@csrf
                                    <button class="btn-sm rounded-md px-3 py-1.5 text-xs font-medium text-emerald-700 border border-emerald-200 hover:bg-emerald-50">✓ Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('admin.registrations.reject', $r) }}" class="inline" onsubmit="return confirm('Tolak pendaftaran ini?')">@csrf
                                    <button class="btn-sm rounded-md px-3 py-1.5 text-xs font-medium text-rose-600 border border-rose-200 hover:bg-rose-50">✕ Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            @include('admin._partials.empty-state', ['title' => 'Tidak ada pendaftaran menunggu', 'description' => 'Semua pendaftaran sudah diverifikasi.'])
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $registrations->links() }}
</div>
@endsection
