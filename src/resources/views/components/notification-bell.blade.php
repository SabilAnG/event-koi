@php
    $unreadCount = auth()->user()?->unreadNotifications()->count() ?? 0;
@endphp
<div class="relative" x-data="{
        open: false,
        items: [],
        unread: {{ $unreadCount }},
        loading: false,
        async load() {
            if (this.loading) return;
            this.loading = true;
            try {
                const res = await fetch('{{ route('notifications.dropdown') }}', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                this.items = data.items;
                this.unread = data.unread_count;
            } finally { this.loading = false; }
        }
     }"
     @click.outside="open = false"
     x-init="setInterval(() => load(), 30000)">

    <button @click="open = !open; if (open) load()"
            class="relative inline-flex items-center justify-center h-9 w-9 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition"
            aria-label="Notifikasi">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <span x-show="unread > 0" x-cloak
              class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center h-4 min-w-[16px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-semibold leading-none">
            <span x-text="unread > 9 ? '9+' : unread"></span>
        </span>
    </button>

    <div x-show="open" x-cloak x-transition.opacity
         class="absolute right-0 mt-2 w-80 origin-top-right rounded-xl bg-white shadow-lg ring-1 ring-slate-200 overflow-hidden z-50">

        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800 text-sm">Notifikasi</h3>
            <form method="POST" action="{{ route('notifications.markAllRead') }}">@csrf
                <button class="text-xs text-brand-600 hover:underline">Tandai semua dibaca</button>
            </form>
        </div>

        <div class="max-h-96 overflow-y-auto">
            <template x-if="items.length === 0">
                <div class="py-10 px-4 text-center">
                    <svg class="h-10 w-10 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5"/></svg>
                    <p class="mt-2 text-xs text-slate-500">Tidak ada notifikasi baru</p>
                </div>
            </template>

            <template x-for="item in items" :key="item.id">
                <a :href="item.url" @click.prevent="window.location.href = item.url"
                   class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition border-b border-slate-100 last:border-0">
                    <span class="shrink-0 mt-0.5">
                        <template x-if="item.type === 'registration_approved' || item.type === 'payment_verified'">
                            <span class="h-7 w-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                            </span>
                        </template>
                        <template x-if="item.type === 'registration_rejected' || item.type === 'payment_rejected'">
                            <span class="h-7 w-7 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </span>
                        </template>
                        <template x-if="item.type === 'event_reminder'">
                            <span class="h-7 w-7 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </span>
                        </template>
                        <template x-if="!['registration_approved','payment_verified','registration_rejected','payment_rejected','event_reminder'].includes(item.type)">
                            <span class="h-7 w-7 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs">📩</span>
                        </template>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-slate-700 line-clamp-2" x-text="item.title"></p>
                        <p class="text-xs text-slate-400 mt-0.5" x-text="item.time_ago"></p>
                    </div>
                </a>
            </template>
        </div>

        <a href="{{ route('notifications.index') }}" class="block text-center text-xs text-brand-600 hover:bg-slate-50 py-2.5 border-t border-slate-100">
            Lihat semua notifikasi →
        </a>
    </div>
</div>
