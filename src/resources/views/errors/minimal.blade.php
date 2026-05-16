@php
    $code = $code ?? 500;
    $config = match ($code) {
        401 => ['title' => 'Belum Masuk', 'subtitle' => 'Anda perlu login untuk mengakses halaman ini.', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'color' => 'amber'],
        403 => ['title' => 'Akses Ditolak', 'subtitle' => 'Anda tidak memiliki izin untuk membuka halaman ini. Hubungi admin jika ini kesalahan.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'color' => 'rose'],
        404 => ['title' => 'Halaman Tidak Ditemukan', 'subtitle' => 'Halaman yang Anda cari tidak ada atau sudah dipindahkan.', 'icon' => 'M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'sky'],
        419 => ['title' => 'Sesi Kadaluarsa', 'subtitle' => 'Halaman kadaluarsa karena tidak aktif terlalu lama. Silakan refresh & coba lagi.', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'amber'],
        429 => ['title' => 'Terlalu Banyak Permintaan', 'subtitle' => 'Mohon tunggu sebentar sebelum mencoba lagi.', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'color' => 'amber'],
        500 => ['title' => 'Terjadi Kesalahan', 'subtitle' => 'Maaf, terjadi kesalahan di server. Tim kami sudah diberitahu.', 'icon' => 'M12 9v2m0 4h.01M5 19h14a2 2 0 001.74-3l-7.07-12a2 2 0 00-3.48 0L3.26 16a2 2 0 001.74 3z', 'color' => 'rose'],
        503 => ['title' => 'Sedang Maintenance', 'subtitle' => 'Aplikasi sedang dalam perawatan. Mohon kembali sebentar lagi.', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'color' => 'amber'],
        default => ['title' => 'Terjadi Kesalahan', 'subtitle' => $exception?->getMessage() ?: 'Maaf, terjadi kesalahan tidak terduga.', 'icon' => 'M12 9v2m0 4h.01M5 19h14a2 2 0 001.74-3l-7.07-12a2 2 0 00-3.48 0L3.26 16a2 2 0 001.74 3z', 'color' => 'rose'],
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} · {{ $config['title'] }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-100 flex flex-col">
    <header class="bg-white border-b border-slate-200">
        <div class="mx-auto max-w-7xl px-4 py-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2 font-semibold text-slate-800">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl gradient-brand text-white font-bold shadow-sm">K</span>
                <span>{{ config('app.name') }}</span>
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="card max-w-lg w-full p-8 sm:p-10 text-center">
            <div class="mx-auto h-20 w-20 rounded-2xl bg-{{ $config['color'] }}-50 text-{{ $config['color'] }}-500 flex items-center justify-center">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $config['icon'] }}"/>
                </svg>
            </div>
            <p class="mt-5 text-xs font-mono text-slate-400 tracking-widest uppercase">Error {{ $code }}</p>
            <h1 class="mt-2 text-2xl sm:text-3xl font-bold text-slate-800">{{ $config['title'] }}</h1>
            <p class="mt-3 text-sm text-slate-500">{{ $config['subtitle'] }}</p>

            @auth
                <div class="mt-4 inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Login sebagai <strong class="text-slate-800">{{ auth()->user()->name }}</strong>
                    <span class="text-slate-400">·</span>
                    <span class="text-slate-500">{{ auth()->user()->roles->first()?->name ?? 'user' }}</span>
                </div>
            @endauth

            <div class="mt-6 flex flex-col sm:flex-row justify-center gap-2">
                <a href="{{ url()->previous() }}" class="btn-ghost">← Kembali</a>
                <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="btn-primary">
                    {{ auth()->check() ? 'Ke Dashboard' : 'Ke Beranda' }}
                </a>
            </div>
        </div>
    </main>

    <footer class="px-4 py-4 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </footer>
</body>
</html>
