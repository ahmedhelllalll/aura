@extends('layouts.app')

@section('content')
<section class="h-screen w-full pt-20 lg:pt-24 flex flex-col overflow-hidden bg-transparent">
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 overflow-hidden">
        
        {{-- Left: Image Pane (Fixed) --}}
        <div class="h-[40vh] lg:h-full w-full relative group bg-aura-onyx overflow-hidden shadow-[20px_0_50px_rgba(0,0,0,0.5)] z-10 border-r border-white/5">
            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-[2s] ease-out group-hover:scale-105">
            
            <div class="absolute top-6 left-6 lg:top-8 lg:left-8 z-20 text-[8px] uppercase tracking-[0.4em] text-white/50 flex items-center gap-4 bg-aura-dark/60 backdrop-blur-md px-6 py-2 border border-white/5">
                <a href="{{ url('/#shop-section') }}" class="hover:text-aura-gold transition-colors">Boutique</a>
                <span class="text-white/20">/</span>
                <span class="text-aura-gold drop-shadow-md">{{ $product->name }}</span>
            </div>
        </div>

        {{-- Right: Info Pane (Internal Scroll) --}}
        <div class="h-[60vh] lg:h-full w-full overflow-y-auto custom-scrollbar bg-transparent relative flex flex-col p-6 pb-32 lg:p-20">
            <div class="max-w-xl mx-auto w-full my-auto reveal opacity-0">
                
                <p class="text-[9px] uppercase tracking-[0.5em] text-aura-gold mb-4 italic font-light">
                    @if(is_object($product->category))
                        {{ $product->category->name }}
                    @elseif(is_array($product->category))
                        {{ $product->category['name'] ?? 'Exclusive Collection' }}
                    @else
                        {{ $product->category ?? 'Exclusive Collection' }}
                    @endif
                </p>
                
                <h1 class="font-display text-4xl lg:text-6xl italic text-aura-soft mb-6 leading-tight drop-shadow-xl">{{ $product->name }}</h1>
                <p class="text-xl lg:text-2xl font-light tracking-widest text-white/80 mb-8">${{ number_format($product->price, 2) }}</p>

                <div class="w-12 h-[1px] bg-aura-gold/30 mb-8"></div>

                <div class="prose prose-invert prose-p:text-[11px] prose-p:font-light prose-p:leading-[2em] prose-p:tracking-wide text-white/60 mb-12">
                    <p>{{ $product->description }}</p>
                </div>

                {{-- Strict Container for Form & Actions --}}
                <div class="bg-aura-onyx/40 backdrop-blur-md border border-white/5 p-8 shadow-2xl">
                    <form action="{{ route('cart.add') }}" method="POST" class="ajax-cart-form space-y-8" data-product-name="{{ $product->name }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div x-data="{ qty: 1 }" class="flex items-center justify-between border-b border-white/5 pb-8">
                            <span class="text-[9px] uppercase tracking-[0.4em] text-white/40">Quantity</span>
                            <div class="flex items-center bg-white/[0.02] border border-white/10 px-4 py-2">
                                <button type="button" @click="if(qty > 1) qty--" class="text-white/40 hover:text-aura-gold px-3 text-lg transition-colors">−</button>
                                <input type="number" name="quantity" x-model="qty" class="w-10 text-center bg-transparent border-none outline-none text-[10px] tracking-widest text-aura-soft appearance-none cursor-default pointer-events-none" readonly>
                                <button type="button" @click="qty++" class="text-white/40 hover:text-aura-gold px-3 text-lg transition-colors">+</button>
                            </div>
                        </div>

                        <button type="submit" class="w-full relative overflow-hidden group border border-aura-gold/30 bg-transparent py-5 hover:bg-aura-gold transition-all duration-700 hover:shadow-[0_0_30px_rgba(212,175,55,0.3)]">
                            <span class="relative z-10 text-[9px] uppercase tracking-[0.6em] font-bold text-aura-gold group-hover:text-aura-dark group-hover:tracking-[0.8em] transition-all duration-700">Add to Bag</span>
                        </button>
                    </form>
                </div>

                <div class="mt-10 flex flex-col gap-3 text-[8px] uppercase tracking-[0.3em] text-white/30 mb-10">
                    <p class="flex items-center gap-3"><span class="w-1 h-1 bg-aura-gold rounded-full"></span> Secure Premium Packaging</p>
                    <p class="flex items-center gap-3"><span class="w-1 h-1 bg-aura-gold rounded-full"></span> Complimentary Global Shipping</p>
                </div>

            </div>
        </div>
        
    </div>
</section>

<script>
    if (typeof gsap !== 'undefined') {
        gsap.to(".reveal", { opacity: 1, y: 0, duration: 1.5, ease: "expo.out", delay: 0.2 });
    }
</script>
@endsection
