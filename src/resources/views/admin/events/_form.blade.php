<form method="POST" action="{{ $action }}" class="space-y-5">
    @csrf
    @if(($method ?? 'POST') !== 'POST') @method($method) @endif

    <div>
        <label class="label">Judul Event <span class="text-rose-500">*</span></label>
        <input name="title" required class="input" value="{{ old('title', $event->title ?? '') }}" placeholder="Contoh: All Indonesia Koi Show 2026">
    </div>

    <div>
        <label class="label">Deskripsi</label>
        <textarea name="description" rows="4" class="input" placeholder="Ceritakan tentang event ini...">{{ old('description', $event->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="label">Tanggal Mulai</label>
            <input name="start_date" type="datetime-local" class="input" value="{{ old('start_date', $event?->start_date?->format('Y-m-d\TH:i')) }}">
        </div>
        <div>
            <label class="label">Tanggal Selesai</label>
            <input name="end_date" type="datetime-local" class="input" value="{{ old('end_date', $event?->end_date?->format('Y-m-d\TH:i')) }}">
        </div>
        <div>
            <label class="label">Buka Pendaftaran</label>
            <input name="registration_open" type="datetime-local" class="input" value="{{ old('registration_open', $event?->registration_open?->format('Y-m-d\TH:i')) }}">
        </div>
        <div>
            <label class="label">Tutup Pendaftaran</label>
            <input name="registration_close" type="datetime-local" class="input" value="{{ old('registration_close', $event?->registration_close?->format('Y-m-d\TH:i')) }}">
        </div>
        <div>
            <label class="label">Max Kontestan</label>
            <input name="max_contestants" type="number" min="0" class="input" value="{{ old('max_contestants', $event?->max_contestants) }}" placeholder="0 = tanpa batas">
        </div>
        <div>
            <label class="label">Biaya Pendaftaran (Rp)</label>
            <input name="entry_fee" type="number" step="1000" min="0" class="input" value="{{ old('entry_fee', $event?->entry_fee) }}" placeholder="0">
        </div>
        <div class="md:col-span-2">
            <label class="label">Status</label>
            <select name="status" class="input">
                @foreach(['draft' => 'Draft', 'published' => 'Publish', 'ongoing' => 'Sedang Berlangsung', 'finished' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $v => $l)
                    <option value="{{ $v }}" @selected(($event?->status?->value ?? 'draft') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
        <a href="{{ route('admin.events.index') }}" class="btn-ghost">Batal</a>
        <button class="btn-primary">Simpan</button>
    </div>
</form>
