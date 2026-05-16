@php
    $flashes = [];
    if (session('success')) $flashes[] = ['type' => 'success', 'message' => session('success')];
    if (session('error'))   $flashes[] = ['type' => 'error',   'message' => session('error')];
    if (session('warning')) $flashes[] = ['type' => 'warning', 'message' => session('warning')];
    if (session('info'))    $flashes[] = ['type' => 'info',    'message' => session('info')];
@endphp

<div x-data="{
        toasts: @js($flashes).map((t, i) => ({ id: Date.now() + i, ...t })),
        add(toast) { this.toasts.push({ id: Date.now(), ...toast }); setTimeout(() => this.remove(this.toasts[this.toasts.length-1].id), 5000); },
        remove(id) { this.toasts = this.toasts.filter(t => t.id !== id); }
     }"
     x-init="toasts.forEach(t => setTimeout(() => remove(t.id), 5000));
             window.addEventListener('toast', e => add(e.detail));"
     class="fixed top-4 right-4 z-50 space-y-2 max-w-sm w-full pointer-events-none">

    <template x-for="toast in toasts" :key="toast.id">
        <div x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-8"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-8"
             class="pointer-events-auto rounded-xl border bg-white shadow-lg overflow-hidden flex items-start gap-3 p-4"
             :class="{
                'border-emerald-200 bg-emerald-50': toast.type === 'success',
                'border-rose-200 bg-rose-50':       toast.type === 'error',
                'border-amber-200 bg-amber-50':     toast.type === 'warning',
                'border-sky-200 bg-sky-50':         toast.type === 'info',
             }">
            <span class="shrink-0">
                <template x-if="toast.type === 'success'">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="h-5 w-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5 19h14a2 2 0 001.74-3l-7.07-12a2 2 0 00-3.48 0L3.26 16a2 2 0 001.74 3z"/></svg>
                </template>
                <template x-if="toast.type === 'warning'">
                    <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <template x-if="toast.type === 'info'">
                    <svg class="h-5 w-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
            </span>
            <p class="flex-1 text-sm font-medium" :class="{
                'text-emerald-800': toast.type === 'success',
                'text-rose-800':    toast.type === 'error',
                'text-amber-800':   toast.type === 'warning',
                'text-sky-800':     toast.type === 'info',
             }" x-text="toast.message"></p>
            <button @click="remove(toast.id)" class="shrink-0 text-slate-400 hover:text-slate-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </template>
</div>
