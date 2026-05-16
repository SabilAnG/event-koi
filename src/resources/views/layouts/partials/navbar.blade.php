<header class="glass border-b border-slate-200/70 sticky top-0 z-30 supports-[backdrop-filter]:bg-white/60"
        x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 8"
        :class="scrolled ? 'shadow-card border-slate-200/70' : 'border-transparent'">
    <div class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-semibold text-slate-800 group">
            <span class="relative inline-flex h-9 w-9 items-center justify-center rounded-xl gradient-brand text-white font-bold shadow-soft transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                K
            </span>
            <span class="flex flex-col leading-tight">
                <span class="text-sm">{{ config('app.name') }}</span>
                <span class="text-[10px] uppercase tracking-widest text-slate-400 font-normal">Event Platform</span>
            </span>
        </a>

        {{-- Desktop nav --}}
        @php
            $navLink = 'relative px-1 py-1 text-slate-600 font-medium transition-colors duration-200 hover:text-brand-700
                        after:absolute after:left-0 after:-bottom-1 after:h-0.5 after:w-full after:origin-left after:scale-x-0
                        after:rounded-full after:bg-brand-600 after:transition-transform after:duration-300 hover:after:scale-x-100';
            $navActive = 'text-brand-700 after:scale-x-100';
        @endphp
        <nav class="hidden lg:flex items-center gap-7 text-sm">
            <a href="{{ route('events.index') }}" class="{{ $navLink }} {{ request()->routeIs('events.*') ? $navActive : '' }}">Event</a>
            <a href="{{ route('leagues.index') }}" class="{{ $navLink }} {{ request()->routeIs('leagues.*') ? $navActive : '' }}">Liga & Ranking</a>
            @auth
                @hasanyrole('participant|handler|super-admin')
                    <a href="{{ route('dashboard') }}" class="{{ $navLink }} {{ request()->routeIs('dashboard') ? $navActive : '' }}">Dashboard</a>
                    <a href="{{ route('contestants.index') }}" class="{{ $navLink }} {{ request()->routeIs('contestants.*') ? $navActive : '' }}">Koi Saya</a>
                    <a href="{{ route('registrations.index') }}" class="{{ $navLink }} {{ request()->routeIs('registrations.*') ? $navActive : '' }}">Pendaftaran</a>
                @endhasanyrole
                @hasanyrole('judge|super-admin')
                    <a href="{{ route('judge.events') }}" class="{{ $navLink }} {{ request()->routeIs('judge.*') ? $navActive : '' }}">Panel Juri</a>
                @endhasanyrole
                @hasanyrole('super-admin|eo-admin')
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-3 py-1.5 text-brand-700 font-semibold ring-1 ring-inset ring-brand-600/20 transition hover:bg-brand-100">Admin Panel <span aria-hidden="true">&rarr;</span></a>
                @endhasanyrole
            @endauth
        </nav>

        <div class="flex items-center gap-2">
            @auth
                <x-notification-bell />

                {{-- User dropdown desktop --}}
                <div class="hidden sm:block relative" x-data="{ menu: false }" @click.outside="menu = false">
                    <button @click="menu = !menu" class="flex items-center gap-2 rounded-full pl-1 pr-2 py-1 hover:bg-slate-100 transition">
                        <span class="h-8 w-8 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white font-semibold text-sm">
                            {{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0,1)->upper() }}
                        </span>
                        <span class="text-xs font-medium text-slate-700 hidden md:inline truncate max-w-[100px]">{{ auth()->user()->name }}</span>
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="menu" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-56 origin-top-right rounded-2xl bg-white shadow-elevated ring-1 ring-slate-200/70 overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="text-sm font-medium text-slate-800 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        @hasanyrole('participant|handler|super-admin')
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Dashboard</a>
                        @endhasanyrole
                        <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">⚙ Profil & Password</a>
                        @hasanyrole('participant|handler|super-admin')
                            <a href="{{ route('contestants.index') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Koi Saya</a>
                            <a href="{{ route('registrations.index') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Pendaftaran</a>
                        @endhasanyrole
                        @hasanyrole('judge|super-admin')
                            <a href="{{ route('judge.events') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Panel Juri</a>
                        @endhasanyrole
                        @hasanyrole('super-admin|eo-admin')
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm font-medium text-brand-700 hover:bg-brand-50">Admin Panel</a>
                        @endhasanyrole
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100">@csrf
                            <button class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex btn-ghost text-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary text-sm">Daftar Gratis</a>
            @endauth

            {{-- Mobile menu toggle --}}
            <button class="lg:hidden p-1.5 rounded-md text-slate-600 hover:bg-slate-100" @click="open = !open" aria-label="Menu">
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden border-t border-slate-200 px-4 py-3 space-y-1 glass">
        <a href="{{ route('events.index') }}" class="block px-3 py-2 rounded-lg text-sm hover:bg-slate-100">Event</a>
        <a href="{{ route('leagues.index') }}" class="block px-3 py-2 rounded-lg text-sm hover:bg-slate-100">Liga & Ranking</a>
        @auth
            @hasanyrole('participant|handler|super-admin')
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm hover:bg-slate-100">Dashboard</a>
                <a href="{{ route('contestants.index') }}" class="block px-3 py-2 rounded-lg text-sm hover:bg-slate-100">Koi Saya</a>
                <a href="{{ route('registrations.index') }}" class="block px-3 py-2 rounded-lg text-sm hover:bg-slate-100">Pendaftaran</a>
            @endhasanyrole
            @hasanyrole('judge|super-admin')<a href="{{ route('judge.events') }}" class="block px-3 py-2 rounded-lg text-sm hover:bg-slate-100">Panel Juri</a>@endhasanyrole
            @hasanyrole('super-admin|eo-admin')<a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm bg-brand-50 text-brand-700 font-medium">Admin Panel</a>@endhasanyrole
            <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-slate-100">@csrf
                <button class="w-full text-left px-3 py-2 rounded-lg text-sm text-rose-600 hover:bg-rose-50">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-sm hover:bg-slate-100">Masuk</a>
            <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-sm bg-brand-600 text-white text-center">Daftar Gratis</a>
        @endauth
    </div>
</header>
