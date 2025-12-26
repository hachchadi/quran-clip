<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-3 bg-red-500 border border-transparent rounded-2xl font-bold text-sm text-white hover:bg-red-600 active:scale-95 transition-all duration-300 shadow-lg shadow-red-500/20 disabled:opacity-50']) }}>
    {{ $slot }}
</button>

