@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="label">Nama Bank <span class="text-rose-500">*</span></label>
        <input name="bank_name" value="{{ old('bank_name', $account->bank_name ?? '') }}" class="input" placeholder="BCA, BNI, Mandiri..." required>
    </div>
    <div>
        <label class="label">Nomor Rekening <span class="text-rose-500">*</span></label>
        <input name="account_number" value="{{ old('account_number', $account->account_number ?? '') }}" class="input font-mono" placeholder="1234567890" required>
    </div>
    <div class="md:col-span-2">
        <label class="label">Atas Nama <span class="text-rose-500">*</span></label>
        <input name="account_holder" value="{{ old('account_holder', $account->account_holder ?? '') }}" class="input" placeholder="PT Koi Show Indonesia" required>
    </div>
    <div>
        <label class="label">Cabang</label>
        <input name="branch" value="{{ old('branch', $account->branch ?? '') }}" class="input" placeholder="KCP Jakarta">
    </div>
    <div>
        <label class="label">Urutan Tampil</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $account->sort_order ?? 0) }}" class="input" min="0">
        <p class="help-text">Angka kecil tampil di atas.</p>
    </div>
    <div class="md:col-span-2">
        <label class="label">Instruksi Tambahan</label>
        <textarea name="instructions" rows="3" class="input" placeholder="Contoh: Mohon transfer sesuai nominal invoice. Cantumkan no. invoice di berita transfer.">{{ old('instructions', $account->instructions ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $account->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500/30">
            <span>Rekening aktif (tampil ke peserta)</span>
        </label>
    </div>
</div>
