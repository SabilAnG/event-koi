@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="label">Nama Venue <span class="text-rose-500">*</span></label>
        <input name="name" value="{{ old('name', $venue->name ?? '') }}" class="input" placeholder="Contoh: GOR Senayan" required>
    </div>
    <div>
        <label class="label">Kota</label>
        <input name="city" value="{{ old('city', $venue->city ?? '') }}" class="input" placeholder="Jakarta">
    </div>
    <div>
        <label class="label">Provinsi</label>
        <input name="province" value="{{ old('province', $venue->province ?? '') }}" class="input" placeholder="DKI Jakarta">
    </div>
    <div>
        <label class="label">Negara</label>
        <input name="country" value="{{ old('country', $venue->country ?? 'Indonesia') }}" class="input">
    </div>
    <div>
        <label class="label">Kapasitas</label>
        <input type="number" name="capacity" value="{{ old('capacity', $venue->capacity ?? '') }}" class="input" placeholder="500">
        <p class="help-text">Jumlah maksimal pengunjung</p>
    </div>
    <div class="md:col-span-2">
        <label class="label">Alamat Lengkap</label>
        <input name="address" value="{{ old('address', $venue->address ?? '') }}" class="input" placeholder="Jl. Pintu Satu Senayan, Gelora, Tanah Abang...">
    </div>
</div>
