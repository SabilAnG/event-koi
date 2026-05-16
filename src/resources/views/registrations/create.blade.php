@extends('layouts.app')
@section('title', 'Daftar Event')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 space-y-5">
    <a href="{{ route('events.show', $event->slug) }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke detail event
    </a>

    <div>
        <p class="text-xs uppercase tracking-widest text-brand-600 font-semibold">Pendaftaran</p>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-800 mt-1">{{ $event->title }}</h1>
        <p class="text-sm text-slate-500 mt-1">Pilih koi & kategori yang ingin Anda daftarkan</p>
    </div>

    @if($contestants->isEmpty())
        <div class="card p-8 text-center bg-amber-50 border-amber-200">
            <svg class="h-12 w-12 text-amber-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4z"/></svg>
            <p class="mt-3 font-medium text-amber-800">Anda belum punya profil koi</p>
            <p class="text-sm text-amber-700 mt-1">Tambahkan koi Anda terlebih dahulu untuk mendaftar event ini.</p>
            <a href="{{ route('contestants.create') }}" class="btn-primary mt-4 inline-flex">+ Tambah Koi Pertama</a>
        </div>
    @else
        <div x-data="{ rows: [{ contestant_id: '', event_category_id: '' }] }" class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <form method="POST" action="{{ route('registrations.store', $event) }}" class="lg:col-span-2 card p-5 sm:p-6 space-y-4">
                @csrf
                <h2 class="font-semibold text-slate-800">Pilih Koi & Kategori</h2>

                <template x-for="(row, idx) in rows" :key="idx">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-semibold text-slate-500" x-text="`KOI #${idx + 1}`"></p>
                            <button type="button" @click="rows.splice(idx, 1)" x-show="rows.length > 1" class="text-xs text-rose-600 hover:underline">Hapus</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="label">Pilih Koi</label>
                                <select :name="`items[${idx}][contestant_id]`" x-model="row.contestant_id" class="input" required>
                                    <option value="">— Pilih koi —</option>
                                    @foreach($contestants as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}{{ $c->breed ? ' ('.$c->breed.($c->size_cm ? ', '.$c->size_cm.'cm' : '').')' : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">Pilih Kategori</label>
                                <select :name="`items[${idx}][event_category_id]`" x-model="row.event_category_id" class="input">
                                    <option value="">— Pilih kategori —</option>
                                    @foreach($event->categories as $cat)
                                        <option value="{{ $cat->id }}" data-fee="{{ $cat->fee }}">{{ $cat->name }} — Rp {{ number_format($cat->fee, 0, ',', '.') }}</option>
                                    @endforeach
                                </select>
                                @if($event->categories->isNotEmpty())
                                    <p class="help-text">Pilih sesuai ukuran/breed koi Anda</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </template>

                <button type="button" @click="rows.push({ contestant_id: '', event_category_id: '' })" class="btn-ghost w-full">+ Tambah koi lain</button>

                <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
                    <a href="{{ route('events.show', $event->slug) }}" class="btn-ghost">Batal</a>
                    <button class="btn-primary">Lanjut ke Pembayaran</button>
                </div>
            </form>

            {{-- Summary --}}
            <aside class="card p-5 sm:p-6 h-fit lg:sticky lg:top-20">
                <h3 class="font-semibold text-slate-800">Ringkasan</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Event</dt><dd class="font-medium text-right truncate ml-2">{{ $event->title }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Tanggal</dt><dd class="font-medium">{{ optional($event->start_date)->locale('id')->translatedFormat('d M Y') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Lokasi</dt><dd class="font-medium text-right truncate ml-2">{{ $event->venue?->city ?? '—' }}</dd></div>
                </dl>

                <div class="mt-5 pt-4 border-t border-slate-200 space-y-2 text-xs text-slate-600 leading-relaxed">
                    <p class="font-semibold text-slate-700 text-sm">📌 Setelah daftar:</p>
                    <ol class="list-decimal list-inside space-y-1 ml-1">
                        <li>Anda akan terima invoice</li>
                        <li>Transfer ke rekening admin</li>
                        <li>Upload bukti transfer</li>
                        <li>Admin verifikasi (1×24 jam)</li>
                        <li>Tiket QR aktif untuk hadir event</li>
                    </ol>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-200">
                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-700">
                        ⏱️ Bayar dalam <strong>1×24 jam</strong> setelah pendaftaran, atau pendaftaran otomatis dibatalkan.
                    </div>
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
