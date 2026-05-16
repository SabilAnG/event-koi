@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="label">Nama Organisasi <span class="text-rose-500">*</span></label>
        <input name="name" value="{{ old('name', $organization->name ?? '') }}" class="input" required>
    </div>
    <div>
        <label class="label">Email Kontak</label>
        <input type="email" name="contact_email" value="{{ old('contact_email', $organization->contact_email ?? '') }}" class="input" placeholder="info@org.com">
    </div>
    <div>
        <label class="label">Telepon Kontak</label>
        <input name="contact_phone" value="{{ old('contact_phone', $organization->contact_phone ?? '') }}" class="input" placeholder="+62...">
    </div>
    <div>
        <label class="label">Kota</label>
        <input name="city" value="{{ old('city', $organization->city ?? '') }}" class="input">
    </div>
    <div>
        <label class="label">Provinsi</label>
        <input name="province" value="{{ old('province', $organization->province ?? '') }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="label">Alamat Lengkap</label>
        <input name="address" value="{{ old('address', $organization->address ?? '') }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $organization->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500/30">
            <span>Organisasi aktif</span>
        </label>
    </div>
</div>
