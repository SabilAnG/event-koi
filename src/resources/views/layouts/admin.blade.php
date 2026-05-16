<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        {{-- Mobile backdrop --}}
        <div x-show="sidebarOpen" x-cloak
             x-transition.opacity.duration.200ms
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-30 md:hidden"
             @click="sidebarOpen = false"
             @keydown.escape.window="sidebarOpen = false"></div>

        @include('layouts.partials.admin-sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('layouts.partials.admin-topbar')

            <x-toast />

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] w-full mx-auto">
                <div class="animate-fade-up">
                @if ($errors->any())
                    <div role="alert" class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700 shadow-soft">
                        <p class="font-medium mb-1 flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5 19h14a2 2 0 001.74-3l-7.07-12a2 2 0 00-3.48 0L3.26 16a2 2 0 001.74 3z"/></svg>
                            Mohon perbaiki kesalahan berikut:
                        </p>
                        <ul class="list-disc list-inside space-y-1 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
                </div>
            </main>

            <footer class="px-4 sm:px-6 lg:px-8 py-4 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} {{ config('app.name') }} Admin · Powered by Laravel + Livewire
            </footer>
        </div>
    </div>

    @livewireScripts
</body>
</html>
