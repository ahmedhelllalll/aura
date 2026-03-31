@extends('layouts.app')

@section('content')
<section class="min-h-[80vh] flex items-center justify-center relative px-8">
    <div class="max-w-xl mx-auto text-center z-10">
        <h1 class="font-display text-8xl lg:text-9xl text-aura-gold italic mb-6">500</h1>
        <h2 class="text-xs uppercase tracking-[0.5em] text-white/50 mb-8">Internal Server Error</h2>
        
        <p class="text-[10px] uppercase tracking-[0.2em] font-light text-white/40 leading-loose mb-12">
            Our atelier is currently experiencing technical difficulties. Please allow us a moment to restore elegance.
        </p>

        <a href="{{ url('/') }}" class="inline-block border border-aura-gold/30 px-10 py-4 text-[9px] uppercase tracking-[0.3em] hover:bg-aura-gold hover:text-aura-dark transition-all duration-500 font-bold">
            Return to Boutique
        </a>
    </div>
    
    <div class="absolute inset-0 flex items-center justify-center opacity-5 pointer-events-none">
        <span class="font-display text-[30vw] italic text-red-500 overflow-hidden">500</span>
    </div>
</section>
@endsection
