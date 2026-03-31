@extends('layouts.app')

@section('content')
<section class="pt-32 pb-24 px-6 lg:px-20 bg-aura-dark min-h-screen" x-data="{ mobileFilters: false }">
    <!-- Header Section -->
    <div class="mb-20 flex flex-col md:flex-row justify-between items-start md:items-end gap-8 border-b border-white/5 pb-10">
        <div class="space-y-4">
            <h1 class="font-display text-5xl lg:text-7xl italic text-aura-soft">The Boutique</h1>
            <p class="text-[10px] tracking-[0.5em] uppercase text-aura-gold/40">Curated objects & architectural pieces</p>
        </div>
        
        <!-- Mobile Filter Trigger -->
        <button @click="mobileFilters = true" class="lg:hidden flex items-center gap-4 px-8 py-4 border border-white/10 text-[10px] uppercase tracking-[0.3em] text-aura-soft/60 hover:border-aura-gold/30 hover:text-aura-soft transition-all">
            Filters —
        </button>

        <div class="hidden lg:flex items-center gap-12">
            <span class="text-[9px] uppercase tracking-[0.4em] opacity-40 italic">{{ $products->total() }} pieces found</span>
            <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-6" id="sort-form">
                @foreach(request()->except('sort', 'page') as $key => $value)
                    @if(is_array($value))
                        @foreach($value as $v)
                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <select name="sort" onchange="this.form.submit()" class="bg-transparent border-none text-[10px] uppercase tracking-[0.3em] text-aura-gold/60 focus:ring-0 cursor-pointer hover:text-aura-gold transition-colors">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Arrivals</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Boutique Rating</option>
                </select>
            </form>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-16 relative">
        <!-- Desktop Sidebar -->
        <aside class="hidden lg:block lg:col-span-3 space-y-16 sticky top-36 h-fit overflow-y-auto pb-10 custom-scrollbar pr-4 border-r border-white/5">
            <form action="{{ route('shop.index') }}" method="GET" class="space-y-16">
                @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
                
                @include('partials.shop-filters')
            </form>
        </aside>

        <!-- Product Grid -->
        <main class="col-span-1 lg:col-span-9">
            @if($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-24">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                
                <div class="mt-32 border-t border-white/5 pt-12">
                    {{ $products->links('partials.pagination') }}
                </div>
            @else
                <div class="h-96 flex flex-col items-center justify-center text-center space-y-8">
                    <h3 class="font-display text-4xl italic text-aura-gold/20">A Quiet Catalog</h3>
                    <p class="text-[10px] uppercase tracking-[0.4em] text-white/10 italic">No pieces found matching your current refinement.</p>
                    <a href="{{ route('shop.index') }}" class="px-12 py-5 border border-aura-gold/20 text-[9px] uppercase tracking-[0.5em] text-aura-gold/60 hover:bg-aura-gold hover:text-aura-dark transition-all duration-700">Explore All</a>
                </div>
            @endif
        </main>

        <!-- Mobile Filter Modal -->
        <div x-show="mobileFilters" x-cloak class="fixed inset-0 z-[200] overflow-hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-aura-dark/95 backdrop-blur-3xl transition-opacity" @click="mobileFilters = false" x-transition:enter="ease-out duration-500" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>
            
            <div class="fixed inset-y-0 right-0 max-w-full flex">
                <div class="w-screen max-w-md" x-transition:enter="transform transition ease-in-out duration-700" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transform transition ease-in-out duration-500" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">
                    <div class="h-full flex flex-col bg-aura-dark shadow-2xl p-10 relative">
                        <div class="flex items-center justify-between mb-20">
                            <h2 class="font-display text-3xl italic text-aura-soft">Filter Selection</h2>
                            <button @click="mobileFilters = false" class="text-[10px] uppercase tracking-widest opacity-40 italic hover:opacity-100 transition-opacity">Close —</button>
                        </div>
                        
                        <div class="flex-1 overflow-y-auto custom-scrollbar pr-2 pb-10">
                            <form action="{{ route('shop.index') }}" method="GET" class="space-y-16">
                                @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
                                @include('partials.shop-filters', ['mobile' => true])
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    window.initAura = () => {
        gsap.registerPlugin(ScrollTrigger);
        
        gsap.utils.toArray(".product-card").forEach((card, i) => {
            gsap.to(card, {
                scrollTrigger: { 
                    trigger: card, 
                    start: "top 95%",
                    once: true
                },
                opacity: 1, 
                y: 0, 
                duration: 1.5, 
                ease: "power4.out", 
                delay: (i % 3) * 0.15
            });
        });
    };
</script>
@endsection
