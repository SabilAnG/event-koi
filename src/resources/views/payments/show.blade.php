@extends('layouts.app')
@section('title', 'Invoice '.$invoice->number)

@php
    $statusVal = $invoice->status?->value ?? $invoice->status;
    $isPaid    = $statusVal === 'paid';
    $isExpired = $statusVal === 'expired';
    $bankAccounts = \App\Models\BankAccount::active()->get();
    $latestPayment = $invoice->payments()->latest()->first();
    $pendingPayment = $invoice->payments()->where('status', 'pending')->latest()->first();
    $regEvent = $invoice->registration?->event;
    $reg = $invoice->registration;
    $regApproved = ($reg?->status?->value ?? $reg?->status) === 'approved';
    $tickets = $reg?->items()->with('contestant', 'eventCategory')->get() ?? collect();
    // Trigger auto-download tiket pertama saat invoice baru saja jadi paid (dari polling redirect)
    $justPaid = request()->boolean('just_paid');
@endphp

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8 space-y-6"
     @if ($pendingPayment && !$isPaid)
        x-data="invoiceStatusPoll({{ $invoice->id }}, '{{ route('invoices.status', $invoice) }}')"
        x-init="start()"
     @endif
>
    {{-- Invoice header --}}
    <div class="card p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-xs font-mono text-slate-500">{{ $invoice->number }}</p>
                <h1 class="text-2xl font-bold text-slate-800 mt-1">Tagihan Pendaftaran</h1>
                @if ($regEvent)
                    <p class="text-sm text-slate-600 mt-1">{{ $regEvent->title }}</p>
                @endif
            </div>
            <span class="badge {{ $isPaid ? 'badge-success' : ($isExpired ? 'badge-danger' : ($statusVal === 'unpaid' ? 'badge-warning' : 'badge-neutral')) }}">
                {{ $statusVal }}
            </span>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span class="tabular-nums">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Diskon</span><span class="tabular-nums">Rp {{ number_format($invoice->discount, 0, ',', '.') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Pajak</span><span class="tabular-nums">Rp {{ number_format($invoice->tax, 0, ',', '.') }}</span></div>
            <div class="col-span-2 flex justify-between border-t border-slate-200 pt-3 mt-2">
                <span class="font-semibold">Total</span>
                <span class="text-xl font-bold tabular-nums text-slate-800">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="btn-ghost">Unduh PDF Invoice</a>
        </div>
    </div>

    @if ($isPaid)
        {{-- ✅ LUNAS — Success banner besar dengan animation + tiket --}}
        <div class="card p-6 sm:p-8 bg-gradient-to-br from-emerald-50 via-white to-emerald-50 border-emerald-300 shadow-sm relative overflow-hidden">
            <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-emerald-100 opacity-50"></div>
            <div class="absolute -right-16 bottom-0 h-40 w-40 rounded-full bg-emerald-50 opacity-70"></div>

            <div class="relative">
                <div class="flex items-start gap-4">
                    <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-white shadow-lg shrink-0">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div class="flex-1">
                        <h2 class="text-xl sm:text-2xl font-bold text-emerald-800">🎉 Pembayaran Lunas!</h2>
                        <p class="text-sm text-emerald-700 mt-1">
                            Terima kasih! Pembayaran Anda telah diverifikasi pada
                            <strong>{{ optional($invoice->paid_at)->locale('id')->translatedFormat('d M Y · H:i') }}</strong>.
                        </p>
                        @if ($regApproved)
                            <p class="text-sm text-emerald-700 mt-2">
                                ✅ Pendaftaran Anda <strong>disetujui</strong>. Tiket QR Anda sudah aktif & siap dibawa ke event.
                            </p>
                        @else
                            <p class="text-sm text-emerald-700 mt-2">
                                ⏳ Admin akan segera memproses persetujuan pendaftaran Anda.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Tiket QR section --}}
                @if ($tickets->isNotEmpty())
                    <div class="mt-6 pt-6 border-t border-emerald-200">
                        <h3 class="font-semibold text-slate-800 flex items-center gap-2">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            Tiket QR Anda ({{ $tickets->count() }})
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">📥 Download & simpan di HP Anda. Akan discan saat check-in di lokasi event.</p>

                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($tickets as $idx => $item)
                                <a href="{{ $regApproved ? route('tickets.pdf', $item) : '#' }}"
                                   target="_blank"
                                   @class([
                                       'flex items-center gap-3 rounded-xl border bg-white p-4 transition',
                                       'border-emerald-200 hover:border-emerald-400 hover:shadow-md cursor-pointer' => $regApproved,
                                       'border-slate-200 opacity-60 cursor-not-allowed' => !$regApproved,
                                   ])
                                   @if(!$regApproved) onclick="event.preventDefault(); alert('Tiket aktif setelah pendaftaran disetujui admin.');" @endif
                                   @if($justPaid && $idx === 0 && $regApproved)
                                       data-auto-download="true"
                                   @endif>
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 shrink-0">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-medium text-slate-800 truncate">{{ $item->contestant?->name ?? 'Koi' }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $item->eventCategory?->name ?? '—' }}</p>
                                    </div>
                                    <span class="text-xs font-medium text-emerald-700">📥 PDF</span>
                                </a>
                            @endforeach
                        </div>

                        @if (! $regApproved)
                            <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-3 mt-4">
                                ℹ Tiket akan aktif untuk di-download setelah admin menyetujui pendaftaran Anda. Status saat ini: <strong>{{ $reg?->status?->value ?? 'pending' }}</strong>
                            </p>
                        @endif
                    </div>
                @endif

                <div class="mt-6 pt-6 border-t border-emerald-200 flex flex-wrap gap-2">
                    <a href="{{ route('registrations.show', $reg) }}" class="btn-primary">Lihat Detail Pendaftaran →</a>
                    <a href="{{ route('dashboard') }}" class="btn-ghost">Ke Dashboard</a>
                </div>
            </div>
        </div>

        {{-- Auto-trigger first ticket download when just paid (from polling reload) --}}
        @if ($justPaid && $regApproved && $tickets->isNotEmpty())
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    setTimeout(() => {
                        const link = document.querySelector('[data-auto-download]');
                        if (link) {
                            const a = document.createElement('a');
                            a.href = link.href;
                            a.target = '_blank';
                            a.rel = 'noopener';
                            document.body.appendChild(a);
                            a.click();
                            a.remove();
                        }
                        // Show success toast via event
                        window.dispatchEvent(new CustomEvent('toast', { detail: {
                            type: 'success',
                            message: '🎉 Pembayaran berhasil diverifikasi! Tiket QR sedang diunduh otomatis.'
                        }}));
                    }, 800);
                });
            </script>
        @endif

    @elseif ($isExpired)
        <div class="card p-6 bg-rose-50 border-rose-200">
            <div class="flex items-start gap-3">
                <svg class="h-6 w-6 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5 19h14a2 2 0 001.74-3l-7.07-12a2 2 0 00-3.48 0L3.26 16a2 2 0 001.74 3z"/></svg>
                <div class="flex-1">
                    <p class="font-semibold text-rose-800">Pendaftaran Kadaluarsa</p>
                    <p class="text-sm text-rose-700 mt-1">Maaf, pendaftaran ini telah kadaluarsa karena pembayaran tidak dilakukan dalam waktu <strong>1×24 jam</strong>. Silakan daftar ulang jika masih ingin ikut event ini.</p>
                    @if ($regEvent && $regEvent->isRegistrationOpen())
                        <a href="{{ route('registrations.create', $regEvent) }}" class="btn-primary mt-4 inline-flex">Daftar Ulang</a>
                    @else
                        <p class="text-xs text-rose-600 mt-3">Periode pendaftaran event ini sudah ditutup.</p>
                    @endif
                </div>
            </div>
        </div>

    @elseif ($pendingPayment)
        {{-- 🟡 PENDING — banner dengan polling auto-detect verifikasi --}}
        <div class="card p-6 bg-amber-50 border-amber-200 relative overflow-hidden">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-amber-100 text-amber-700 shrink-0 relative">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="absolute -top-0.5 -right-0.5 h-3 w-3 rounded-full bg-amber-500 animate-ping"></span>
                </span>
                <div class="flex-1">
                    <p class="font-semibold text-amber-800 flex items-center gap-2">
                        Menunggu Verifikasi Admin
                        <span class="text-[10px] font-normal bg-white border border-amber-300 text-amber-700 rounded-full px-2 py-0.5">
                            <span class="inline-block h-1.5 w-1.5 bg-emerald-500 rounded-full mr-1 animate-pulse"></span>
                            Cek status otomatis
                        </span>
                    </p>
                    <p class="text-sm text-amber-700 mt-1">Bukti transfer Anda sudah kami terima. Halaman ini akan <strong>otomatis update</strong> begitu admin memverifikasi (1×24 jam).</p>
                    <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                        <div><span class="text-slate-500">Dari:</span> {{ $pendingPayment->sender_name }} ({{ $pendingPayment->sender_bank }})</div>
                        <div><span class="text-slate-500">Ke:</span> {{ $pendingPayment->bankAccount?->bank_name }} {{ $pendingPayment->bankAccount?->account_number }}</div>
                        <div><span class="text-slate-500">Nominal:</span> Rp {{ number_format($pendingPayment->amount, 0, ',', '.') }}</div>
                        <div><span class="text-slate-500">Tgl Transfer:</span> {{ optional($pendingPayment->transferred_at)->locale('id')->translatedFormat('d M Y') }}</div>
                    </div>
                    @if ($pendingPayment->proof_path)
                        <a href="{{ \Illuminate\Support\Facades\Storage::url($pendingPayment->proof_path) }}" target="_blank" class="text-xs text-amber-700 underline mt-2 inline-block">Lihat bukti yang dikirim →</a>
                    @endif
                    <form method="POST" action="{{ route('payments.manual.destroy', [$invoice, $pendingPayment]) }}" class="mt-3" onsubmit="return confirm('Batalkan dan upload ulang?')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-rose-600 hover:underline">Batalkan & upload ulang</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Alpine polling component --}}
        <script>
            if (!window.invoiceStatusPoll) {
                window.invoiceStatusPoll = function (invoiceId, statusUrl) {
                    return {
                        timer: null,
                        async check() {
                            try {
                                const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                                if (!res.ok) return;
                                const d = await res.json();
                                if (d.invoice_status === 'paid') {
                                    clearInterval(this.timer);
                                    // Mark "just paid" in sessionStorage so reloaded page can auto-download
                                    sessionStorage.setItem('just_paid_invoice_' + invoiceId, '1');
                                    window.location.href = d.invoice_url + '?just_paid=1';
                                } else if (d.payment_status === 'failed') {
                                    clearInterval(this.timer);
                                    window.location.reload();
                                }
                            } catch (e) { /* ignore */ }
                        },
                        start() {
                            this.check();
                            // Polling 10s — balance antara UX (cepat detect) & load (reduce server)
                            this.timer = setInterval(() => this.check(), 10000);
                        },
                        destroy() { clearInterval(this.timer); },
                    };
                };
            }
        </script>

    @else
        {{-- Belum upload bukti — countdown + form upload --}}
        @if ($invoice->due_date)
            <div x-data="countdown('{{ $invoice->due_date->toIso8601String() }}')"
                 x-init="start()"
                 class="card p-5 border-amber-200 bg-amber-50">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-amber-800">Batas Waktu Pembayaran</p>
                            <p class="text-xs text-amber-700">Bayar sebelum {{ $invoice->due_date->locale('id')->translatedFormat('d M Y · H:i') }} atau pendaftaran otomatis dibatalkan.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-amber-800">
                        <div class="flex flex-col items-center"><span class="text-2xl font-bold tabular-nums" x-text="hh">--</span><span class="text-[10px] uppercase">Jam</span></div>
                        <span class="text-2xl font-bold">:</span>
                        <div class="flex flex-col items-center"><span class="text-2xl font-bold tabular-nums" x-text="mm">--</span><span class="text-[10px] uppercase">Menit</span></div>
                        <span class="text-2xl font-bold">:</span>
                        <div class="flex flex-col items-center"><span class="text-2xl font-bold tabular-nums" x-text="ss">--</span><span class="text-[10px] uppercase">Detik</span></div>
                    </div>
                </div>
                <p x-show="expired" x-cloak class="mt-3 text-sm text-rose-700 font-medium">
                    ⚠ Waktu habis. <a href="{{ route('invoices.show', $invoice) }}" class="underline">Refresh halaman</a> untuk konfirmasi.
                </p>
            </div>

            <script>
                if (!window.countdown) {
                    window.countdown = function (target) {
                        return {
                            hh: '--', mm: '--', ss: '--', expired: false,
                            start() {
                                const tick = () => {
                                    const diff = Math.max(0, new Date(target).getTime() - Date.now());
                                    if (diff <= 0) { this.expired = true; this.hh = this.mm = this.ss = '00'; return; }
                                    const totalSec = Math.floor(diff / 1000);
                                    const h = Math.floor(totalSec / 3600);
                                    const m = Math.floor((totalSec % 3600) / 60);
                                    const s = totalSec % 60;
                                    this.hh = String(h).padStart(2, '0');
                                    this.mm = String(m).padStart(2, '0');
                                    this.ss = String(s).padStart(2, '0');
                                };
                                tick();
                                this._t = setInterval(tick, 1000);
                            },
                            destroy() { clearInterval(this._t); },
                        };
                    };
                }
            </script>
        @endif

        @if ($latestPayment && $latestPayment->status?->value === 'failed' && $latestPayment->rejection_reason)
            <div class="card p-4 bg-rose-50 border-rose-200">
                <p class="font-semibold text-rose-800 text-sm">Pembayaran sebelumnya ditolak</p>
                <p class="text-sm text-rose-700 mt-1"><strong>Alasan:</strong> {{ $latestPayment->rejection_reason }}</p>
                <p class="text-xs text-rose-600 mt-1">Silakan upload bukti transfer ulang dengan data yang benar. Anda diberi waktu tambahan 24 jam.</p>
            </div>
        @endif

        {{-- Rekening tujuan --}}
        <div class="card p-6">
            <h2 class="text-lg font-semibold text-slate-800">1. Transfer ke salah satu rekening berikut</h2>
            <p class="text-sm text-slate-500 mt-1">Mohon transfer <strong>tepat</strong> sebesar <span class="font-mono text-slate-800">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span> agar memudahkan verifikasi.</p>

            @if ($bankAccounts->isEmpty())
                <div class="mt-4 rounded-lg bg-amber-50 border border-amber-200 p-4 text-sm text-amber-700">
                    Rekening pembayaran belum dikonfigurasi. Mohon hubungi admin.
                </div>
            @else
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($bankAccounts as $bank)
                        <div class="rounded-xl border border-slate-200 p-4 bg-slate-50">
                            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">{{ $bank->bank_name }}</p>
                            <p class="text-lg font-mono font-bold text-slate-800 mt-1 select-all">{{ $bank->account_number }}</p>
                            <p class="text-sm text-slate-700 mt-1">a/n {{ $bank->account_holder }}</p>
                            @if ($bank->branch)
                                <p class="text-xs text-slate-500">Cabang: {{ $bank->branch }}</p>
                            @endif
                            @if ($bank->instructions)
                                <p class="text-xs text-slate-500 mt-2 italic">{{ $bank->instructions }}</p>
                            @endif
                            <button type="button" onclick="navigator.clipboard.writeText('{{ $bank->account_number }}'); this.textContent = '✓ Tersalin';" class="mt-3 text-xs text-brand-600 hover:underline">Salin nomor rekening</button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Form upload --}}
        @if ($bankAccounts->isNotEmpty())
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-slate-800">2. Upload Bukti Transfer</h2>
                <p class="text-sm text-slate-500 mt-1">Setelah transfer, isi form berikut. Admin akan memverifikasi dalam 1×24 jam.</p>

                <form method="POST" action="{{ route('payments.manual.store', $invoice) }}" enctype="multipart/form-data" class="mt-5 space-y-5">
                    @csrf

                    <div>
                        <label class="label">Transfer Ke <span class="text-rose-500">*</span></label>
                        <select name="bank_account_id" class="input" required>
                            <option value="">Pilih rekening tujuan...</option>
                            @foreach ($bankAccounts as $bank)
                                <option value="{{ $bank->id }}" @selected(old('bank_account_id') == $bank->id)>{{ $bank->label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="label">Nama Pengirim <span class="text-rose-500">*</span></label>
                            <input name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" class="input" required>
                            <p class="help-text">Sesuai nama di rekening pengirim</p>
                        </div>
                        <div>
                            <label class="label">Bank Pengirim <span class="text-rose-500">*</span></label>
                            <input name="sender_bank" value="{{ old('sender_bank') }}" class="input" placeholder="BCA, Mandiri, BNI..." required>
                        </div>
                        <div>
                            <label class="label">No. Rekening Pengirim</label>
                            <input name="sender_account" value="{{ old('sender_account') }}" class="input font-mono">
                        </div>
                        <div>
                            <label class="label">Nominal Transfer <span class="text-rose-500">*</span></label>
                            <input type="number" name="amount" value="{{ old('amount', $invoice->total) }}" min="1" step="1" class="input" required>
                            <p class="help-text">Mohon sesuai dengan total invoice</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="label">Tanggal & Jam Transfer <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" name="transferred_at" value="{{ old('transferred_at', now()->format('Y-m-d\TH:i')) }}" max="{{ now()->format('Y-m-d\TH:i') }}" class="input" required>
                        </div>
                    </div>

                    <div>
                        <label class="label">Bukti Transfer (foto / screenshot) <span class="text-rose-500">*</span></label>
                        <input type="file" name="proof" accept="image/*" class="input" required>
                        <p class="help-text">Format: JPG/PNG/WEBP, maksimum 4 MB. Pastikan nominal, nama bank, tanggal, dan no. referensi terlihat jelas.</p>
                    </div>

                    <div>
                        <label class="label">Catatan (opsional)</label>
                        <textarea name="user_notes" rows="2" class="input" placeholder="Catatan tambahan untuk admin...">{{ old('user_notes') }}</textarea>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
                        <a href="{{ route('registrations.index') }}" class="btn-ghost">Nanti saja</a>
                        <button class="btn-primary">Kirim Bukti Transfer</button>
                    </div>
                </form>
            </div>
        @endif
    @endif

    {{-- Riwayat pembayaran --}}
    @if ($invoice->payments->isNotEmpty())
        <div class="card p-6">
            <h3 class="font-semibold text-slate-800 mb-3">Riwayat Pembayaran</h3>
            <ul class="divide-y divide-slate-100 text-sm">
                @foreach ($invoice->payments()->latest()->get() as $p)
                    @php $sv = $p->status?->value ?? $p->status; @endphp
                    <li class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-medium">Rp {{ number_format($p->amount, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-500">{{ optional($p->created_at)->locale('id')->translatedFormat('d M Y H:i') }}</p>
                            @if ($p->rejection_reason)
                                <p class="text-xs text-rose-600 mt-1">Ditolak: {{ $p->rejection_reason }}</p>
                            @endif
                        </div>
                        <span class="badge {{ $sv === 'success' ? 'badge-success' : ($sv === 'pending' ? 'badge-warning' : 'badge-danger') }}">{{ $sv }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection
