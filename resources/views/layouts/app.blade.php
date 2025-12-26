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
            <div class="flex-1 flex flex-col min-h-screen">
                <header class="sticky top-0 z-40 flex items-center justify-between h-20 px-8 glass border-b-0 m-4 rounded-2xl">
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

                <main class="flex-1 px-8 pb-12">
                    <div class="max-w-7xl mx-auto">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

