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
    </head>
    <body class="font-sans antialiased text-slate-900 selection:bg-brand-100 selection:text-brand-900">
        <div class="min-h-screen relative flex flex-col justify-center items-center py-12 px-4 overflow-hidden bg-[#fafafa] dark:bg-slate-950">
            <!-- Background Orbs -->
            <div class="absolute top-0 -left-4 w-96 h-96 bg-brand-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"></div>
            <div class="absolute bottom-0 -right-4 w-96 h-96 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float" style="animation-delay: 2s"></div>
            
            <div class="relative z-10 w-full flex flex-col items-center">
                <a href="/" class="mb-10 group transition-transform hover:scale-105" wire:navigate>
                    <span class="text-4xl font-bold font-quran text-brand-600 dark:text-brand-400 drop-shadow-sm">
                        QuranClip
                    </span>
                </a>

                <div class="w-full sm:max-w-md glass rounded-[2.5rem] p-8 md:p-10 border-brand-500/10 shadow-2xl">
                    {{ $slot }}
                </div>

                <div class="mt-8 text-center animate-fade-in" style="animation-delay: 0.5s">
                    <p class="text-sm text-slate-500">
                        &copy; {{ date('Y') }} QuranClip. جميع الحقوق محفوظة.
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>

