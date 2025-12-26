<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'QuranClip') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri+Quran:wght@400&family=Readex+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body
    class="font-sans antialiased"
    x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
    x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
    :class="{ 'dark': darkMode }"
>
    <div class="min-h-screen bg-[#fafafa] dark:bg-slate-950 text-slate-800 dark:text-slate-200 selection:bg-brand-100 selection:text-brand-900 transition-colors duration-300">
        <div class="flex">
            <!-- Sidebar -->
            <div class="hidden lg:block">
                <livewire:layout.sidebar-navigation />
            </div>

            <!-- Main content -->
            <div class="flex-1 flex flex-col min-h-screen pb-20 lg:pb-0">
                <header class="sticky top-0 z-40 flex items-center justify-between h-16 lg:h-20 px-4 lg:px-8 glass border-b-0 m-2 lg:m-4 rounded-xl lg:rounded-2xl">
                    <div class="flex items-center gap-4">
                        @if (isset($header))
                            <div class="text-xl font-bold font-quran text-slate-900 dark:text-white">
                                {{ $header }}
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-6">
                        <button @click="darkMode = !darkMode" class="p-2.5 rounded-xl bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 text-slate-500 hover:text-brand-600 transition-all">
                            <svg x-show="!darkMode" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            <svg x-show="darkMode" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-15.66l-.707.707M4.34 19.66l-.707.707M21 12h-1M4 12H3m15.66 8.66l-.707-.707M5.05 5.05l-.707-.707" />
                            </svg>
                        </button>
                        <div class="h-8 w-[1px] bg-slate-200 dark:bg-slate-800"></div>
                        <livewire:layout.navigation />
                    </div>
                </header>

                <main class="flex-1 px-4 lg:px-8 pb-12">
                    <div class="max-w-7xl mx-auto">
                        {{ $slot }}
                    </div>
                </main>

                <!-- Mobile Bottom Navigation -->
                <div class="lg:hidden fixed bottom-4 left-4 right-4 z-50">
                    <nav class="glass rounded-2xl border-brand-500/10 shadow-2xl px-6 py-3 flex items-center justify-between">
                        <a href="{{ route('dashboard') }}" wire:navigate class="flex flex-col items-center gap-1 {{ request()->routeIs('dashboard') ? 'text-brand-600' : 'text-slate-400' }}">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span class="text-[10px] font-bold">الرئيسية</span>
                        </a>
                        <a href="{{ route('library') }}" wire:navigate class="flex flex-col items-center gap-1 {{ request()->routeIs('library') ? 'text-brand-600' : 'text-slate-400' }}">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            <span class="text-[10px] font-bold">المكتبة</span>
                        </a>
                        <a href="{{ route('profile') }}" wire:navigate class="flex flex-col items-center gap-1 {{ request()->routeIs('profile') ? 'text-brand-600' : 'text-slate-400' }}">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="text-[10px] font-bold">حسابي</span>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

