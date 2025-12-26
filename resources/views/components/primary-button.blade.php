<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-3 bg-brand-600 border border-transparent rounded-2xl font-bold text-sm text-white hover:bg-brand-700 focus:bg-brand-700 active:scale-95 transition-all duration-300 shadow-lg shadow-brand-500/20 disabled:opacity-50']) }}>
    {{ $slot }}
</button>

