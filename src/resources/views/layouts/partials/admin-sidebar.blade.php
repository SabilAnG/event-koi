@php
    $nav = [
        ['group' => 'Utama', 'items' => [
            ['route' => 'admin.dashboard',     'label' => 'Dashboard',    'icon' => 'home'],
        ]],
        ['group' => 'Event', 'items' => [
            ['route' => 'admin.events.index',         'label' => 'Event',         'icon' => 'calendar'],
            ['route' => 'admin.venues.index',         'label' => 'Venue',         'icon' => 'map'],
            ['route' => 'admin.contestants.index',    'label' => 'Kontestan',     'icon' => 'fish'],
            ['route' => 'admin.registrations.index',  'label' => 'Pendaftaran',   'icon' => 'clipboard'],
        ]],
        ['group' => 'Penjurian', 'items' => [
            ['route' => 'admin.judges.index',         'label' => 'Juri',          'icon' => 'gavel'],
            ['route' => 'admin.rankings.index',       'label' => 'Ranking',       'icon' => 'trophy'],
        ]],
        ['group' => 'Keuangan', 'items' => [
            ['route' => 'admin.payments.verify',      'label' => 'Verifikasi',    'icon' => 'shield'],
            ['route' => 'admin.payments.index',       'label' => 'Pembayaran',    'icon' => 'card'],
            ['route' => 'admin.invoices.index',       'label' => 'Invoice',       'icon' => 'document'],
            ['route' => 'admin.bank-accounts.index',  'label' => 'Rekening Bank', 'icon' => 'bank'],
        ]],
        ['group' => 'Liga & Sistem', 'items' => [
            ['route' => 'admin.leagues.index',        'label' => 'Liga',          'icon' => 'cup'],
            ['route' => 'admin.reports.index',        'label' => 'Laporan',       'icon' => 'chart'],
            ['route' => 'admin.users.index',          'label' => 'Pengguna',      'icon' => 'users',   'roles' => ['super-admin']],
            ['route' => 'admin.organizations.index',  'label' => 'Organisasi',    'icon' => 'building','roles' => ['super-admin']],
            ['route' => 'admin.settings.index',       'label' => 'Pengaturan',    'icon' => 'cog',     'roles' => ['super-admin']],
            ['route' => 'admin.activity-logs.index',  'label' => 'Activity Log',  'icon' => 'log',     'roles' => ['super-admin']],
        ]],
    ];

    $iconPath = [
        'home'     => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10',
        'calendar' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        'map'      => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m-6 3l6-3',
        'fish'     => 'M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6zM2 12l4 2-4 2v-4zm14 0a.5.5 0 11-1 0 .5.5 0 011 0z',
        'clipboard'=> 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        'gavel'    => 'M14 6l7 7-4 4-7-7m-3 3l3-3m-3 3l-4 4 3 3 4-4M3 21h6',
        'trophy'   => 'M5 4h14v3a5 5 0 11-10 0V4m10 0V4m-5 14v3m-4 0h8',
        'card'     => 'M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z',
        'document' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'cup'      => 'M8 21h8M12 17v4M7 4h10v5a5 5 0 01-10 0V4zM17 7h2a2 2 0 010 4h-2',
        'users'    => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
        'building' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        'chart'    => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'shield'   => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        'bank'     => 'M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11m16-11v11M8 14v3m4-3v3m4-3v3',
        'cog'      => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'log'      => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
    ];

    // Exact-match plus CRUD siblings (create/edit/show/update/destroy).
    // Important: tidak boleh match sibling route dengan prefix yang lebih panjang
    // (mis. admin.payments.verify TIDAK boleh aktifkan admin.payments.index).
    $isActive = function ($routeName) {
        $current = request()->route()?->getName() ?? '';
        if ($current === $routeName) return true;
        $base = preg_replace('/\.(index|create|edit|show|store|update|destroy)$/', '', $routeName);
        // Hanya match jika current route adalah CRUD verb dari base yang sama
        return (bool) preg_match('/^'.preg_quote($base, '/').'\.(index|create|edit|show|store|update|destroy)$/', $current);
    };
@endphp

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed md:static inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-200 flex flex-col
              transform transition-transform duration-200 ease-out md:translate-x-0 shadow-xl md:shadow-none">
    {{-- Brand --}}
    <div class="px-5 py-4 border-b border-slate-800/80 flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-semibold text-white group">
            <span class="relative inline-flex h-9 w-9 items-center justify-center rounded-xl gradient-brand text-white font-bold shadow-md group-hover:scale-105 transition">
                K
                <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2 ring-slate-900"></span>
            </span>
            <span class="flex flex-col leading-tight">
                <span class="text-sm">Koi Show</span>
                <span class="text-[10px] uppercase tracking-widest text-slate-400 font-normal">Admin Panel</span>
            </span>
        </a>
        <button class="md:hidden text-slate-400 hover:text-white p-1" @click="sidebarOpen = false" aria-label="Close menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 overflow-y-auto scrollbar-dark py-4 px-3 space-y-5 text-sm">
        @foreach ($nav as $section)
            <div>
                <div class="px-3 mb-2 text-[10px] uppercase tracking-widest text-slate-500 font-semibold">{{ $section['group'] }}</div>
                <ul class="space-y-0.5">
                    @foreach ($section['items'] as $item)
                        @if (!isset($item['roles']) || auth()->user()?->hasAnyRole($item['roles']))
                            @php $active = $isActive($item['route']); @endphp
                            <li>
                                <a href="{{ route($item['route']) }}"
                                   @click="sidebarOpen = false"
                                   class="group relative flex items-center gap-3 rounded-xl px-3 py-2 transition-all duration-200
                                          {{ $active
                                              ? 'bg-gradient-to-r from-brand-600 to-brand-700 text-white shadow-glow'
                                              : 'text-slate-300 hover:bg-slate-800/80 hover:text-white hover:translate-x-0.5' }}">
                                    @if ($active)
                                        <span class="absolute left-0 top-1.5 bottom-1.5 w-1 rounded-r-full bg-white"></span>
                                    @endif
                                    <svg class="h-5 w-5 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ $active ? '' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $iconPath[$item['icon']] ?? '' }}" />
                                    </svg>
                                    <span class="font-medium">{{ $item['label'] }}</span>
                                    @if ($active)
                                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-white/80"></span>
                                    @endif
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    {{-- Profile --}}
    <div class="p-4 border-t border-slate-800/80">
        <div class="flex items-center gap-3 mb-3">
            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-slate-700 to-slate-800 flex items-center justify-center text-sm font-semibold text-white ring-2 ring-slate-700">
                {{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 1)->upper() }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm text-white truncate font-medium">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->roles->first()?->name ?? '—' }}</p>
            </div>
        </div>
        <a href="{{ route('home') }}" class="flex items-center justify-center gap-1.5 text-xs text-slate-400 hover:text-white transition py-2 rounded-lg hover:bg-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke situs
        </a>
    </div>
</aside>
