<button {{ $attributes->merge(['class' => 'relative inline-flex items-center justify-center px-8 py-3 text-sm font-sans font-medium tracking-widest uppercase transition-all duration-500 rounded-md bg-transparent border border-aura-gold/30 text-aura-gold hover:bg-aura-gold hover:text-aura-dark hover:shadow-luxury-hover focus:outline-none focus:ring-2 focus:ring-aura-gold focus:ring-offset-2 focus:ring-offset-aura-dark']) }}>
    {{ $slot }}
</button>
