<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <div class="mb-8 text-center animate-fade-in">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">تسجيل الدخول</h2>
        <p class="text-sm text-slate-500">عد لإكمال رحلتك الإبداعية مع القرآن الكريم</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form wire:submit="login" class="space-y-6">
        <!-- Email Address -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('البريد الإلكتروني')" class="text-xs font-bold uppercase tracking-wider text-slate-500 mr-1" />
            <div class="relative group">
                <x-text-input wire:model="form.email" id="email" class="block w-full h-12 pr-11 bg-white/50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-brand-500 focus:border-brand-500 transition-all" type="email" name="email" required autofocus autocomplete="username" />
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" /></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <div class="flex justify-between items-center mr-1">
                <x-input-label for="password" :value="__('كلمة المرور')" class="text-xs font-bold uppercase tracking-wider text-slate-500" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-brand-600 hover:text-brand-700 transition-colors" href="{{ route('password.request') }}" wire:navigate>
                        نسيت كلمة المرور؟
                    </a>
                @endif
            </div>

            <div class="relative group">
                <x-text-input wire:model="form.password" id="password" class="block w-full h-12 pr-11 bg-white/50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-brand-500 focus:border-brand-500 transition-all"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
            </div>

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember" class="inline-flex items-center group cursor-pointer">
                <input wire:model="form.remember" id="remember" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-brand-600 shadow-sm focus:ring-brand-500 dark:bg-slate-800 dark:border-slate-700" name="remember">
                <span class="ms-2 text-sm text-slate-600 dark:text-slate-400 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">تذكرني</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="btn-premium w-full shadow-lg shadow-brand-500/20">
                تسجيل الدخول
            </button>
        </div>

        @if (Route::has('register'))
            <div class="text-center pt-4">
                <p class="text-sm text-slate-500">
                    ليس لديك حساب؟ 
                    <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:text-brand-700 transition-colors" wire:navigate>إبدا الآن مجاناً</a>
                </p>
            </div>
        @endif
    </form>
</div>

