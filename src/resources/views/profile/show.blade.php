@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8 space-y-6">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-800">Profil Saya</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola info akun, foto, dan keamanan</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Avatar & info card --}}
        <div class="card p-5 sm:p-6 text-center">
            <div class="relative inline-block">
                @if ($user->avatar)
                    <img src="{{ asset('storage/'.$user->avatar) }}" alt="Avatar" class="h-24 w-24 rounded-full object-cover ring-4 ring-slate-100">
                @else
                    <div class="h-24 w-24 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-white flex items-center justify-center text-3xl font-bold ring-4 ring-slate-100">
                        {{ \Illuminate\Support\Str::of($user->name)->substr(0,1)->upper() }}
                    </div>
                @endif
            </div>
            <h2 class="font-semibold text-slate-800 mt-3">{{ $user->name }}</h2>
            <p class="text-sm text-slate-500">{{ $user->email }}</p>
            <div class="mt-3 flex flex-wrap justify-center gap-1">
                @foreach ($user->roles as $role)
                    <span class="badge-info">{{ $role->name }}</span>
                @endforeach
            </div>
            @if ($user->email_verified_at)
                <p class="mt-3 inline-flex items-center gap-1 text-xs text-emerald-600">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Email terverifikasi
                </p>
            @endif
        </div>

        {{-- Forms --}}
        <div class="lg:col-span-2 space-y-5">
            {{-- Profile info --}}
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="card p-5 sm:p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <h2 class="font-semibold text-slate-800">Informasi Akun</h2>
                    <p class="text-xs text-slate-500 mt-1">Ubah data pribadi Anda. Mengubah email butuh verifikasi ulang.</p>
                </div>

                <div>
                    <label class="label">Nama Lengkap</label>
                    <input name="name" required value="{{ old('name', $user->name) }}" class="input">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label">Email</label>
                    <input name="email" type="email" required value="{{ old('email', $user->email) }}" class="input">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                    <p class="help-text">⚠ Jika diubah, perlu verifikasi ulang email</p>
                </div>

                <div>
                    <label class="label">No. WhatsApp / HP</label>
                    <input name="phone" value="{{ old('phone', $user->phone) }}" class="input" placeholder="+62...">
                </div>

                <div>
                    <label class="label">Foto Profil</label>
                    <input type="file" name="avatar" accept="image/*" class="input">
                    <p class="help-text">JPG/PNG/WEBP max 2 MB</p>
                    @if ($user->avatar)
                        <form method="POST" action="{{ route('profile.avatar.destroy') }}" class="mt-2 inline" onsubmit="return confirm('Hapus avatar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:underline">× Hapus foto profil</button>
                        </form>
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>

            {{-- Password --}}
            <form method="POST" action="{{ route('profile.password') }}" class="card p-5 sm:p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <h2 class="font-semibold text-slate-800">Ganti Password</h2>
                    <p class="text-xs text-slate-500 mt-1">Gunakan password yang kuat dan tidak dipakai di tempat lain.</p>
                </div>

                <div>
                    <label class="label">Password Lama</label>
                    <input name="current_password" type="password" required class="input">
                    @error('current_password') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="label">Password Baru</label>
                        <input name="password" type="password" required class="input" placeholder="Min. 8 karakter">
                        @error('password') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Konfirmasi Password</label>
                        <input name="password_confirmation" type="password" required class="input">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button class="btn-primary">Ganti Password</button>
                </div>
            </form>

            {{-- Two-Factor Auth --}}
            <a href="{{ route('profile.two-factor') }}" class="card-hover p-5 sm:p-6 block group">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-slate-800 flex items-center gap-2">
                            <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Two-Factor Authentication (2FA)
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">Tingkatkan keamanan akun dengan kode dari aplikasi authenticator</p>
                    </div>
                    @if ($user->two_factor_confirmed_at)
                        <span class="badge-success">Aktif</span>
                    @else
                        <span class="badge-warning">Belum Aktif</span>
                    @endif
                </div>
            </a>

            {{-- Account info --}}
            <div class="card p-5 sm:p-6">
                <h2 class="font-semibold text-slate-800">Info Akun</h2>
                <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Bergabung</dt><dd class="font-medium mt-1">{{ $user->created_at?->locale('id')->translatedFormat('d M Y') }}</dd></div>
                    <div><dt class="text-xs text-slate-500 uppercase tracking-wider">Status</dt><dd class="font-medium mt-1 capitalize">{{ $user->status?->value }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
