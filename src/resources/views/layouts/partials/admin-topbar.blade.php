@php
    $pageTitle = trim((string) view()->yieldContent('title'));
    if ($pageTitle === '') $pageTitle = 'Admin';
    $primaryRole = auth()->user()->roles->first()?->name;
@endphp
<header class="bg-white/90 backdrop-blur border-b border-slate-200 sticky top-0 z-20">
    <div class="px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0 flex-1">
            <button class="md:hidden -ml-1 p-1.5 rounded-md text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition"
                    @click="sidebarOpen = true"
                    aria-label="Open menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="min-w-0 flex items-center gap-2">
                <h1 class="text-base sm:text-lg font-semibold text-slate-800 truncate">{{ $pageTitle }}</h1>
            </div>
        </div>

        {{-- Global search admin --}}
        <div class="hidden lg:block relative w-72" x-data="{ q: '', open: false, results: [], loading: false,
            async search() {
                if (this.q.length < 2) { this.results = []; this.open = false; return; }
                this.loading = true;
                try {
                    const res = await fetch('{{ route('admin.search.quick') }}?q=' + encodeURIComponent(this.q), { headers: { 'Accept': 'application/json' } });
                    const d = await res.json();
                    this.results = d.results;
                    this.open = true;
                } finally { this.loading = false; }
            } }" @click.outside="open = false">
            <form action="{{ route('admin.search') }}" method="GET">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" name="q" x-model="q" @input.debounce.300ms="search()" @focus="if (results.length) open = true"
                           placeholder="Cari event, user, koi..."
                           class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 bg-slate-50 text-sm focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                </div>
            </form>
            <div x-show="open && results.length > 0" x-cloak x-transition.opacity
                 class="absolute mt-2 w-full rounded-xl bg-white shadow-lg ring-1 ring-slate-200 overflow-hidden z-30 max-h-96 overflow-y-auto">
                <template x-for="item in results" :key="item.type + '_' + item.id">
                    <a :href="item.url" class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition border-b border-slate-100 last:border-0">
                        <span class="shrink-0 text-[10px] uppercase tracking-wider font-semibold px-2 py-1 rounded bg-slate-100 text-slate-600" x-text="item.type"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-slate-800 truncate" x-text="item.title"></p>
                            <p class="text-xs text-slate-500 truncate" x-text="item.sub"></p>
                        </div>
                    </a>
                </template>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 text-sm">
            <x-notification-bell />

            @isset($currentOrganization)
                <a href="{{ route('organizations.index') }}" title="Organisasi aktif" class="hidden md:inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 transition">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16M5 21h14"/></svg>
                    <span class="truncate max-w-[140px]">{{ $currentOrganization->name }}</span>
                </a>
            @endisset

            {{-- User dropdown --}}
            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button @click="open = !open"
                        class="flex items-center gap-2 rounded-lg pl-1 pr-2 py-1 hover:bg-slate-100 transition">
                    <span class="h-8 w-8 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white font-semibold text-sm">
                        {{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 1)->upper() }}
                    </span>
                    <span class="hidden sm:flex flex-col leading-tight text-left">
                        <span class="text-xs font-medium text-slate-800 truncate max-w-[140px]">{{ auth()->user()->name }}</span>
                        @if ($primaryRole)
                            <span class="text-[10px] text-slate-500">{{ $primaryRole }}</span>
                        @endif
                    </span>
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="open" x-cloak x-transition.opacity
                     class="absolute right-0 mt-2 w-56 origin-top-right rounded-xl bg-white shadow-lg ring-1 ring-slate-200 overflow-hidden z-30">
                    <div class="px-4 py-3 border-b border-slate-100">
                        <p class="text-sm font-medium text-slate-800 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.show') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                        Profil & Password
                    </a>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Dashboard Pengguna
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Beranda Situs
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100">@csrf
                        <button class="w-full flex items-center gap-2 px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
