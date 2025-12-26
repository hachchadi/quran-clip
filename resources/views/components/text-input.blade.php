@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white/50 dark:bg-slate-900/50 border-slate-200 dark:border-slate-800 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 rounded-2xl shadow-sm transition-all duration-300 text-slate-900 dark:text-white']) }}>


