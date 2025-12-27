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
    
    <!-- Plyr Player -->
    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        .video-modal-player .plyr {
            height: 100%;
            max-height: 88vh;
            background: transparent !important;
        }
        .video-modal-player .plyr__video-wrapper {
            height: 100% !important;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent !important;
        }
        .video-modal-player video {
            max-height: 88vh;
            width: auto !important;
            margin: 0 auto;
        }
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

    <!-- Global Notification System (Toasts) -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('notifications', {
                list: [],
                add(type, message) {
                    const id = Date.now();
                    this.list.push({ id, type, message });
                    setTimeout(() => this.remove(id), 5000);
                },
                remove(id) {
                    this.list = this.list.filter(n => n.id !== id);
                }
            });
        });

        window.addEventListener('status-update', e => {
            console.log('Status update received:', e.detail);
            let detail = e.detail;
            if (Array.isArray(detail)) detail = detail[0];
            if (detail && detail.message) {
                Alpine.store('notifications').add(detail.type || 'info', detail.message);
            }
        });
    </script>

    <div 
        x-data 
        class="fixed top-8 left-1/2 -translate-x-1/2 z-[9999] w-full max-w-sm flex flex-col gap-3 px-4 pointer-events-none"
    >
        <template x-for="n in $store.notifications.list" :key="n.id">
            <div 
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 -translate-y-10 scale-90"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="glass p-4 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.2)] border flex items-center gap-4 pointer-events-auto"
                :class="{
                    'border-emerald-500/30 bg-emerald-50/95 dark:bg-emerald-950/60': n.type === 'success',
                    'border-red-500/30 bg-red-50/95 dark:bg-red-950/60': n.type === 'error',
                    'border-brand-500/30 bg-brand-50/95 dark:bg-brand-950/60': n.type === 'info'
                }"
            >
                <div 
                    class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-sm"
                    :class="{
                        'bg-emerald-500 text-white': n.type === 'success',
                        'bg-red-500 text-white': n.type === 'error',
                        'bg-brand-600 text-white': n.type === 'info'
                    }"
                >
                    <template x-if="n.type === 'success'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </template>
                    <template x-if="n.type === 'error'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </template>
                    <template x-if="n.type === 'info'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </template>
                </div>
                
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100 leading-tight" x-text="n.message"></p>
                </div>

                <button @click="$store.notifications.remove(n.id)" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </template>
    </div>
    <!-- Plyr Player Script -->
    <script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
</body>
</html>

