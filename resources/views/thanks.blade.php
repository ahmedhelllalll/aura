@extends('layouts.app')

@section('content')
<section class="min-h-screen flex items-center justify-center px-8 relative overflow-hidden">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-aura-gold/5 rounded-full blur-[150px] -z-10"></div>

    <div class="text-center max-w-2xl">
        <div class="mb-12 relative inline-block">
            <svg class="w-24 h-24 text-aura-gold opacity-0 scale-50" id="success-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <div class="absolute inset-0 border border-aura-gold/20 rounded-full scale-150 opacity-0" id="success-ring"></div>
        </div>

        <div class="overflow-hidden mb-2">
            <h1 class="font-display text-6xl md:text-8xl italic reveal-text translate-y-full opacity-0 text-aura-soft">Thank You</h1>
        </div>
        
        <p class="text-[10px] tracking-[0.4em] text-aura-gold mb-8 uppercase opacity-0 reveal-sub">Order ID: {{ $order_number }}</p>

        <div class="overflow-hidden mb-12">
            <p class="text-[10px] uppercase tracking-[0.6em] text-aura-soft/40 reveal-sub translate-y-full">Your curated selection is being prepared</p>
        </div>

        <div class="space-y-8 opacity-0" id="success-actions">
            <p class="text-xs font-light leading-relaxed text-aura-soft/60 max-w-md mx-auto italic">
                An email confirmation has been sent to your inbox. We will notify you once your objects begin their journey to you.
            </p>
            
            <div class="pt-10 flex flex-col md:flex-row items-center justify-center gap-8">
                <a href="/" class="text-[9px] uppercase tracking-[0.4em] text-aura-gold hover:text-white transition-colors border-b border-aura-gold/20 pb-2">Return to Boutique</a>
                <span class="hidden md:block w-8 h-[1px] bg-white/5"></span>
                <a href="#" class="text-[9px] uppercase tracking-[0.4em] opacity-40 hover:opacity-100 transition-opacity">Track Order —</a>
            </div>
        </div>
    </div>
</section>

<script>
    window.initAura = () => {
        const tl = gsap.timeline({ defaults: { ease: "expo.out", duration: 2 } });

        tl.to("#success-check", { opacity: 1, scale: 1, duration: 1.5 })
          .to("#success-ring", { opacity: 1, scale: 1, duration: 2, ease: "power4.out" }, "-=1")
          .to(".reveal-text", { y: 0, opacity: 1 }, "-=1.5")
          .to(".reveal-sub", { y: 0, opacity: 1, stagger: 0.2 }, "-=1.2")
          .to("#success-actions", { opacity: 1, y: -20, duration: 1.5 }, "-=1");
    };
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:italic@1&display=swap');
    .font-display { font-family: 'Bodoni Moda', serif; }
</style>
@endsection