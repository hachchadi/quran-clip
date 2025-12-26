<div class="hidden lg:flex flex-col h-[calc(100vh-2rem)] m-4 w-72 glass rounded-[2.5rem] border-brand-500/10 shadow-2xl transition-all duration-500">
    <!-- Brand Logo -->
    <div class="flex items-center justify-center h-24 px-6 border-b border-brand-500/5">
        <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 transition-transform hover:scale-105" wire:navigate>
            <div class="w-10 h-10 bg-brand-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-brand-600/20 group-hover:rotate-12 transition-transform">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
            </div>
            <span class="text-2xl font-bold font-quran text-brand-600 dark:text-brand-400 tracking-tight">
                QuranClip
            </span>
        </a>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 py-8 space-y-3 overflow-y-auto scrollbar-none">
        <div class="px-4 mb-4">
            <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">القائمة الرئيسية</span>
        </div>

        <a href="{{ route('dashboard') }}" 
           wire:navigate
           class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('dashboard') ? 'bg-brand-600 text-white shadow-xl shadow-brand-600/20 active-nav' : 'text-slate-500 hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-brand-900/20' }}">
            <div class="transition-transform group-hover:scale-110 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-brand-600' }}">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <span class="text-sm font-bold">لوحة التحكم</span>
        </a>

        <a href="{{ route('library') }}" 
           wire:navigate
           class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('library') ? 'bg-brand-600 text-white shadow-xl shadow-brand-600/20 active-nav' : 'text-slate-500 hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-brand-900/20' }}">
            <div class="transition-transform group-hover:scale-110 {{ request()->routeIs('library') ? 'text-white' : 'text-slate-400 group-hover:text-brand-600' }}">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <span class="text-sm font-bold">المكتبة القرآنية</span>
        </a>


        <!-- Add more nav items here if needed -->
    </nav>

    <!-- Bottom Actions / Profile -->
    <div class="p-6 mt-auto border-t border-brand-500/5">
        <a href="{{ route('profile') }}" 
           wire:navigate
           class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('profile') ? 'bg-brand-600 text-white shadow-xl shadow-brand-600/20' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
            <div class="transition-transform group-hover:scale-110 {{ request()->routeIs('profile') ? 'text-white' : 'text-slate-400' }}">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <span class="text-sm font-bold">الملف الشخصي</span>
        </a>

        <div class="mt-6 flex items-center justify-between px-4">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-brand-100 dark:bg-brand-900 flex items-center justify-center text-brand-600 text-xs font-bold">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex flex-col">
                    <span class="text-xs font-bold text-slate-800 dark:text-white truncate max-w-[80px]">
                        {{ auth()->user()->name }}
                    </span>
                    <span class="text-[9px] text-slate-400">عضو مميز</span>
                </div>
            </div>
            
            <button wire:click="logout" class="p-2 text-slate-400 hover:text-red-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
            </button>

        </div>
    </div>
</div>

