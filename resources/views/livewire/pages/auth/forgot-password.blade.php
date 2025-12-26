<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div>
    <div class="mb-8 text-center animate-fade-in">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">استعادة كلمة المرور</h2>
        <p class="text-sm text-slate-500">لا تقلق، سنساعدك في الوصول إلى حسابك مرة أخرى</p>
    </div>

    <div class="mb-6 p-4 rounded-xl bg-brand-50 dark:bg-brand-950/30 border border-brand-100 dark:border-brand-900/30 text-sm text-brand-800 dark:text-brand-300">
        نسيت كلمة المرور؟ لا مشكلة. فقط أخبرنا ببريدك الإلكتروني وسنرسل لك رابطاً لاستعادة كلمة المرور يتيح لك اختيار كلمة مرور جديدة.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="space-y-6">
        <!-- Email Address -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('البريد الإلكتروني')" class="text-xs font-bold uppercase tracking-wider text-slate-500 mr-1" />
            <div class="relative group">
                <x-text-input wire:model="email" id="email" class="block w-full h-12 pr-11 bg-white/50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-brand-500 focus:border-brand-500 transition-all" type="email" name="email" required autofocus />
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="btn-premium w-full shadow-lg shadow-brand-500/20">
                إرسال رابط الاستعادة
            </button>
        </div>

        <div class="text-center pt-2">
            <a class="text-sm font-semibold text-slate-500 hover:text-brand-600 transition-colors" href="{{ route('login') }}" wire:navigate>
                العودة لتسجيل الدخول
            </a>
        </div>
    </form>
</div>

