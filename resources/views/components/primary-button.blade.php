<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold rounded-lg text-xs uppercase tracking-widest transition duration-300 shadow-lg shadow-brand-neon/10 hover:shadow-brand-neon/25 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-neon focus:ring-offset-brand-dark']) }}>
    {{ $slot }}
</button>
