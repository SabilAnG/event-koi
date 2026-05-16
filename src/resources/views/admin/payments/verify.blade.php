@extends('layouts.admin')
@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="space-y-5">
    @include('admin._partials.page-header', [
        'title' => 'Verifikasi Pembayaran',
        'subtitle' => 'Review bukti transfer manual dari peserta',
    ])

    <form method="GET" class="filter-bar">
        <div class="flex gap-2 flex-1">
            @foreach (['pending' => 'Menunggu', 'success' => 'Disetujui', 'failed' => 'Ditolak', '' => 'Semua'] as $val => $label)
                <a href="?status={{ $val }}" class="px-3 py-1.5 rounded-lg text-sm border {{ $status === $val ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @forelse ($payments as $p)
            @php $sv = $p->status?->value ?? $p->status; @endphp
            <div class="card overflow-hidden">
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-mono text-slate-500">{{ $p->invoice?->number }}</p>
                            <p class="font-semibold text-slate-800 mt-1 truncate">{{ $p->invoice?->user?->name ?? '—' }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $p->invoice?->registration?->event?->title ?? '—' }}</p>
                        </div>
                        <span class="badge {{ $sv === 'success' ? 'badge-success' : ($sv === 'pending' ? 'badge-warning' : 'badge-danger') }}">{{ $sv }}</span>
                    </div>

                    <dl class="grid grid-cols-2 gap-3 mt-4 text-xs">
                        <div>
                            <dt class="text-slate-500">Pengirim</dt>
                            <dd class="font-medium mt-0.5">{{ $p->sender_name }}</dd>
                            <dd class="text-slate-500">{{ $p->sender_bank }} {{ $p->sender_account }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Ke Rekening</dt>
                            <dd class="font-medium mt-0.5">{{ $p->bankAccount?->bank_name }}</dd>
                            <dd class="font-mono text-slate-500">{{ $p->bankAccount?->account_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Nominal Transfer</dt>
                            <dd class="font-bold tabular-nums mt-0.5">Rp {{ number_format($p->amount, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Tagihan Invoice</dt>
                            <dd class="font-bold tabular-nums mt-0.5 {{ (float)$p->amount === (float)$p->invoice?->total ? 'text-emerald-700' : 'text-rose-600' }}">
                                Rp {{ number_format($p->invoice?->total ?? 0, 0, ',', '.') }}
                                @if ((float)$p->amount !== (float)$p->invoice?->total)
                                    <span class="text-[10px] block">⚠ Tidak sesuai</span>
                                @endif
                            </dd>
                        </div>
                        <div class="col-span-2">
                            <dt class="text-slate-500">Tanggal Transfer</dt>
                            <dd class="font-medium mt-0.5">{{ optional($p->transferred_at)->locale('id')->translatedFormat('d M Y H:i') }}</dd>
                        </div>
                        @if ($p->user_notes)
                            <div class="col-span-2">
                                <dt class="text-slate-500">Catatan Pengirim</dt>
                                <dd class="mt-0.5 italic">"{{ $p->user_notes }}"</dd>
                            </div>
                        @endif
                    </dl>

                    @if ($p->proof_path)
                        <a href="{{ \Illuminate\Support\Facades\Storage::url($p->proof_path) }}" target="_blank" class="mt-4 block rounded-lg border border-slate-200 overflow-hidden hover:border-brand-400 transition">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($p->proof_path) }}" alt="Bukti transfer" class="w-full h-48 object-cover">
                        </a>
                    @endif

                    @if ($sv === 'pending')
                        <div class="mt-4 grid grid-cols-2 gap-2">
                            <form method="POST" action="{{ route('admin.payments.approve', $p) }}" onsubmit="return confirm('Setujui pembayaran ini? Invoice akan ditandai LUNAS.')">
                                @csrf
                                <button class="btn-success w-full btn-sm">✓ Setujui</button>
                            </form>
                            <details class="relative">
                                <summary class="btn-danger w-full btn-sm cursor-pointer list-none">✕ Tolak</summary>
                                <form method="POST" action="{{ route('admin.payments.reject', $p) }}" class="absolute right-0 mt-2 w-72 card p-3 space-y-2 shadow-lg z-10">
                                    @csrf
                                    <textarea name="rejection_reason" rows="3" required class="input text-sm" placeholder="Alasan ditolak (nominal salah, bukti palsu, dll)..."></textarea>
                                    <button class="btn-danger btn-sm w-full">Konfirmasi Tolak</button>
                                </form>
                            </details>
                        </div>
                    @else
                        @if ($p->verified_at)
                            <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-500">
                                Diverifikasi oleh <strong>{{ $p->verifier?->name }}</strong> pada {{ $p->verified_at->locale('id')->translatedFormat('d M Y H:i') }}
                                @if ($p->rejection_reason)
                                    <p class="text-rose-600 mt-1"><strong>Alasan:</strong> {{ $p->rejection_reason }}</p>
                                @endif
                                @if ($p->admin_notes)
                                    <p class="mt-1"><strong>Catatan admin:</strong> {{ $p->admin_notes }}</p>
                                @endif
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <div class="card lg:col-span-2">
                @include('admin._partials.empty-state', [
                    'title' => 'Tidak ada pembayaran menunggu verifikasi',
                    'description' => 'Semua bukti transfer sudah diverifikasi.',
                ])
            </div>
        @endforelse
    </div>

    {{ $payments->links() }}
</div>
@endsection
