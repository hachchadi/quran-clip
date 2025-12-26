<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <div class="mb-8 text-center animate-fade-in">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">إنشاء حساب جديد</h2>
        <p class="text-sm text-slate-500">ابدأ رحلتك في تحويل القرآن الكريم إلى محتوى بصري مذهل</p>
    </div>

    <form wire:submit="register" class="space-y-5">
        <!-- Name -->
        <div class="space-y-2">
            <x-input-label for="name" :value="__('الاسم الكامل')" class="text-xs font-bold uppercase tracking-wider text-slate-500 mr-1" />
            <div class="relative group">
                <x-text-input wire:model="name" id="name" class="block w-full h-12 pr-11 bg-white/50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-brand-500 focus:border-brand-500 transition-all font-sans" type="text" name="name" required autofocus autocomplete="name" />
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('البريد الإلكتروني')" class="text-xs font-bold uppercase tracking-wider text-slate-500 mr-1" />
            <div class="relative group">
                <x-text-input wire:model="email" id="email" class="block w-full h-12 pr-11 bg-white/50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-brand-500 focus:border-brand-500 transition-all font-sans" type="email" name="email" required autocomplete="username" />
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" /></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <x-input-label for="password" :value="__('كلمة المرور')" class="text-xs font-bold uppercase tracking-wider text-slate-500 mr-1" />
            <div class="relative group">
                <x-text-input wire:model="password" id="password" class="block w-full h-12 pr-11 bg-white/50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-brand-500 focus:border-brand-500 transition-all font-sans"
                                type="password"
                                name="password"
                                required autocomplete="new-password" />
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" class="text-xs font-bold uppercase tracking-wider text-slate-500 mr-1" />
            <div class="relative group">
                <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block w-full h-12 pr-11 bg-white/50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-brand-500 focus:border-brand-500 transition-all font-sans"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-4">
            <button type="submit" class="btn-premium w-full shadow-lg shadow-brand-500/20">
                إنشاء الحساب
            </button>
        </div>

        <div class="text-center pt-2">
            <p class="text-sm text-slate-500">
                لديك حساب بالفعل؟ 
                <a class="font-bold text-brand-600 hover:text-brand-700 transition-colors" href="{{ route('login') }}" wire:navigate>
                    تسجيل الدخول
                </a>
            </p>
        </div>
    </form>
</div>

