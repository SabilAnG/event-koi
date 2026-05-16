@extends('layouts.app')
@section('title', 'Tambah Koi')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 space-y-5">
    <div>
        <a href="{{ route('contestants.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-brand-600 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <h1 class="page-title mt-2">Tambah Koi Baru</h1>
        <p class="page-subtitle">Lengkapi data koi Anda di bawah ini</p>
    </div>

    <form method="POST" action="{{ route('contestants.store') }}" enctype="multipart/form-data" class="card p-5 sm:p-6 space-y-5">
        @csrf
        <div>
            <label class="label">Nama Koi <span class="text-rose-500">*</span></label>
            <input name="name" class="input" required value="{{ old('name') }}" placeholder="Contoh: Ratu Merah">
            <p class="help-text">Nama panggilan untuk koi Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="label">Breed (Jenis)</label>
                <select name="breed" class="input">
                    <option value="">Pilih breed...</option>
                    @foreach (['Kohaku','Sanke','Showa','Utsuri','Bekko','Shusui','Ogon','Asagi','Goshiki','Tancho','Hi Utsuri','Ki Utsuri','Ginrin'] as $b)
                        <option value="{{ $b }}" @selected(old('breed') === $b)>{{ $b }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Variety</label>
                <input name="variety" class="input" value="{{ old('variety') }}" placeholder="Tancho, Doitsu, Maruten...">
            </div>
            <div>
                <label class="label">Gender</label>
                <select name="gender" class="input">
                    <option value="">Tidak diketahui</option>
                    <option value="male" @selected(old('gender') === 'male')>Jantan</option>
                    <option value="female" @selected(old('gender') === 'female')>Betina</option>
                    <option value="unknown" @selected(old('gender') === 'unknown')>Belum bisa ditentukan</option>
                </select>
            </div>
            <div>
                <label class="label">Ukuran (cm)</label>
                <input name="size_cm" type="number" min="0" max="120" class="input" value="{{ old('size_cm') }}" placeholder="Contoh: 35">
                <p class="help-text">Panjang total koi saat ini</p>
            </div>
            <div>
                <label class="label">Bloodline / Breeder</label>
                <input name="bloodline" class="input" value="{{ old('bloodline') }}" placeholder="Sakai, Dainichi, Marusei...">
            </div>
            <div>
                <label class="label">Tanggal Lahir / Tahun</label>
                <input name="birth_date" type="date" class="input" value="{{ old('birth_date') }}">
            </div>
        </div>

        <div>
            <label class="label">Foto Koi</label>
            <input name="photo" type="file" accept="image/*" class="input">
            <p class="help-text">JPG/PNG/WEBP, maksimum 4 MB. Foto sebaiknya menampilkan koi tampak atas saat di kolam.</p>
        </div>

        <div>
            <label class="label">Deskripsi</label>
            <textarea name="description" rows="3" class="input" placeholder="Ceritakan tentang koi Anda...">{{ old('description') }}</textarea>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-slate-100">
            <a href="{{ route('contestants.index') }}" class="btn-ghost">Batal</a>
            <button class="btn-primary">Simpan Koi</button>
        </div>
    </form>
</div>
@endsection
