<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-900 dark:text-white font-quran">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12 space-y-12 animate-fade-in">
        <!-- Profile Header/Intro -->
        <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-brand-600 to-emerald-700 p-12 text-white shadow-2xl shadow-brand-500/20">
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h1 class="text-4xl font-bold font-quran mb-4">إعدادات الحساب</h1>
                <p class="text-brand-100 text-lg max-w-2xl">قم بإدارة معلومات حسابك، كلمة المرور، وتفضيلات الأمان لضمان أفضل تجربة مع QuranClip.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-12">
            <!-- Information Section -->
            <section class="glass rounded-[2.5rem] p-10 border-brand-500/5 shadow-xl transition-all hover:shadow-2xl hover:shadow-brand-500/10">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </section>

            <!-- Password Section -->
            <section class="glass rounded-[2.5rem] p-10 border-brand-500/5 shadow-xl transition-all hover:shadow-2xl hover:shadow-brand-500/10">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </section>

            <!-- Danger Zone -->
            <section class="glass rounded-[2.5rem] p-10 border-red-500/10 shadow-xl border-2 transition-all hover:shadow-2xl hover:shadow-red-500/10 bg-red-50/10 dark:bg-red-950/5">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

