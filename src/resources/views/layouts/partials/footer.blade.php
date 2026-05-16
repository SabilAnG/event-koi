<footer class="mt-16 bg-slate-900 text-slate-300 relative">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-brand-500/60 to-transparent"></div>
    <div class="mx-auto max-w-7xl px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="md:col-span-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-semibold text-white group w-fit">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl gradient-brand text-white font-bold shadow-soft transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-3">K</span>
                <span>{{ config('app.name') }}</span>
            </a>
            <p class="mt-3 text-sm text-slate-400 max-w-md">Platform digital terdepan untuk event koi show di Indonesia. Daftar online, bayar mudah, dan pantau hasil penjurian secara realtime.</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-white mb-3">Jelajahi</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('events.index') }}" class="inline-block text-slate-400 hover:text-white transition-all duration-200 hover:translate-x-1">Event Mendatang</a></li>
                <li><a href="{{ route('leagues.index') }}" class="inline-block text-slate-400 hover:text-white transition-all duration-200 hover:translate-x-1">Liga & Ranking</a></li>
                <li><a href="{{ route('register') }}" class="inline-block text-slate-400 hover:text-white transition-all duration-200 hover:translate-x-1">Buat Akun</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-white mb-3">Bantuan</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="#" class="inline-block text-slate-400 hover:text-white transition-all duration-200 hover:translate-x-1">Cara Mendaftar</a></li>
                <li><a href="#" class="inline-block text-slate-400 hover:text-white transition-all duration-200 hover:translate-x-1">Pembayaran</a></li>
                <li><a href="#" class="inline-block text-slate-400 hover:text-white transition-all duration-200 hover:translate-x-1">Hubungi Kami</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-slate-800">
        <div class="mx-auto max-w-7xl px-4 py-4 flex flex-col sm:flex-row sm:justify-between gap-2 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }} · Semua hak dilindungi.</p>
            <p>Made with ♥ in Indonesia · Powered by Laravel + Livewire</p>
        </div>
    </div>
</footer>
