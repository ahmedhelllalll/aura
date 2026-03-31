@extends('layouts.app')

@section('content')
<section class="relative min-h-screen flex items-center px-8 lg:px-24 overflow-hidden">
    {{-- Background Image with Lazy Loading --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero-bg.jpg') }}" fetchpriority="high" alt="Luxury Background" class="w-full h-full object-cover scale-105" id="hero-bg-img">
        <div class="absolute inset-0 bg-gradient-to-b from-aura-dark/80 via-aura-dark/60 to-aura-dark/95"></div>
    </div>

    <div class="grid lg:grid-cols-12 w-full gap-12 relative z-10 mt-20">
        <div class="lg:col-span-8">
            <div class="overflow-hidden mb-8">
                <p id="hero-sub" class="text-[11px] tracking-[0.8em] uppercase text-aura-gold font-medium opacity-0 translate-y-full">The Art of Curated Living</p>
            </div>
            <h1 class="font-display text-5xl md:text-8xl lg:text-[11rem] leading-[0.85] tracking-tighter text-aura-soft drop-shadow-2xl">
                <span class="block overflow-hidden"><span class="reveal inline-block translate-y-full italic font-light">Timeless</span></span>
                <span class="block overflow-hidden mt-4"><span class="reveal inline-block translate-y-full md:ml-32">Simplicity</span></span>
            </h1>
            <div class="mt-16 overflow-hidden">
                <div id="hero-cta" class="opacity-0 translate-y-full">
                    <a href="#shop-section" class="group relative inline-flex items-center justify-center px-10 py-5 text-[10px] font-sans font-bold tracking-[0.5em] uppercase transition-all duration-700 bg-transparent border border-aura-gold/40 text-aura-soft hover:bg-aura-gold hover:border-aura-gold hover:text-aura-dark overflow-hidden">
                        <span class="relative z-10">Explore Collection</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="lg:col-span-4 flex flex-col justify-end pb-24">
            <div id="hero-info" class="border-l border-aura-gold/30 pl-8 opacity-0 translate-x-12 backdrop-blur-sm bg-aura-dark/10 p-6">
                <p class="text-[11px] lg:text-xs leading-relaxed uppercase tracking-[0.3em] text-aura-soft/70 mb-8 font-light shadow-black">Where architectural precision meets the softest sensory details.</p>
                <div class="w-16 h-[1px] bg-aura-gold drop-shadow-md"></div>
            </div>
        </div>
    </div>
</section>

<section class="py-32 px-8 lg:px-24 bg-transparent" id="shop-section">
    <div class="flex flex-col md:flex-row justify-between items-baseline md:items-end mb-24 gap-4">
        <h2 class="font-display text-5xl lg:text-7xl italic">The Boutique</h2>
        <span class="text-[9px] tracking-[0.5em] uppercase opacity-40">Selected works & objects</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-32">
        @foreach($products as $product)
        <x-product-card :product="$product" />
        @endforeach
    </div>

    <div class="mt-32 text-center">
        <a href="{{ route('shop.index') }}" class="group relative inline-flex items-center gap-6 text-[10px] uppercase tracking-[0.6em] text-aura-gold hover:text-aura-soft transition-all duration-700">
            <span>Explore Entire Collection</span>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.8" class="group-hover:translate-x-4 transition-transform duration-700">
                <path d="M5 12h14M12 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>
</section>

<section class="py-32 px-8 lg:px-24 border-t border-white/5 relative overflow-hidden fade-up" id="about-section">
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-[10px] tracking-[0.6em] uppercase text-aura-gold mb-8 opacity-60">The Philosophy</p>
        <h2 class="font-display text-4xl lg:text-5xl italic leading-tight mb-12 text-aura-soft">
            We believe in the invisible space between the object and its owner.
        </h2>
        <div class="w-12 h-[1px] bg-aura-gold mx-auto mb-10"></div>
        <p class="text-[11px] lg:text-xs tracking-[0.2em] leading-loose text-aura-soft/50 font-light uppercase">
            Aura is not just about curation; it's an exploration of form, function, and the silence of good design. Every piece in our collection is meticulously selected to elevate the mundane into the extraordinary, reflecting a lifestyle of quiet luxury.
        </p>
    </div>
</section>

<section class="py-32 px-8 lg:px-24 bg-white/[0.01] border-t border-white/5 fade-up" id="contact-section">
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-16">
            <p class="text-[10px] tracking-[0.6em] uppercase text-aura-gold mb-4 opacity-60">Get in Touch</p>
            <h2 class="font-display text-5xl italic text-aura-soft">Concierge</h2>
        </div>
        <form class="space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div class="group relative">
                    <input type="text" placeholder="Full Name" class="w-full bg-transparent border-b border-white/10 py-4 text-[10px] uppercase tracking-widest focus:border-aura-gold outline-none transition-all duration-500 text-white placeholder:text-white/20" required>
                </div>
                <div class="group relative">
                    <input type="email" placeholder="Email Address" class="w-full bg-transparent border-b border-white/10 py-4 text-[10px] uppercase tracking-widest focus:border-aura-gold outline-none transition-all duration-500 text-white placeholder:text-white/20" required>
                </div>
            </div>
            <div class="group relative">
                <textarea placeholder="Your Message" rows="4" class="w-full bg-transparent border-b border-white/10 py-4 text-[10px] uppercase tracking-widest focus:border-aura-gold outline-none transition-all duration-500 text-white placeholder:text-white/20 resize-none" required></textarea>
            </div>
            <div class="text-center mt-12">
                <button type="button" class="relative inline-block py-5 px-16 group bg-transparent border border-aura-gold/30 overflow-hidden transition-all duration-500 hover:bg-aura-gold">
                    <span class="relative text-[9px] uppercase tracking-[0.6em] font-bold text-aura-gold group-hover:text-aura-dark transition-all duration-500">
                        Send Inquiry
                    </span>
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    window.initAura = () => {
        gsap.registerPlugin(ScrollTrigger);
        
        const tl = gsap.timeline({ defaults: { ease: "expo.out", duration: 1.5 } });

        tl.to(".reveal", { y: 0, stagger: 0.35 })
          .to("#hero-sub", { y: 0, opacity: 1 }, "-=2")
          .to("#hero-info", { x: 0, opacity: 1 }, "-=1.8")
          .to("#hero-cta", { y: 0, opacity: 1 }, "-=2");

        gsap.utils.toArray(".product-card").forEach((card, i) => {
            gsap.to(card, {
                scrollTrigger: { 
                    trigger: card, 
                    start: "top 90%",
                    once: true
                },
                opacity: 1, 
                y: 0, 
                duration: 2, 
                ease: "power4.out", 
                delay: (i % 3) * 0.25
            });
        });

        // Animation for About & Contact sections
        gsap.utils.toArray(".fade-up").forEach(section => {
            gsap.from(section, {
                scrollTrigger: {
                    trigger: section,
                    start: "top 85%",
                    once: true
                },
                y: 50,
                opacity: 0,
                duration: 1.5,
                ease: "expo.out"
            });
        });
    };
</script>
@endsection