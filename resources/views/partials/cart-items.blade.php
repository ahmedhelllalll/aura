@if(session('cart') && count(session('cart')) > 0)
<div class="space-y-0 overflow-x-hidden">
@foreach(session('cart') as $id => $details)
<div class="flex items-stretch gap-6 py-10 border-b border-white/5 transition-all duration-700 overflow-x-hidden relative" id="cart-item-{{ $id }}">
    
    <!-- LEFT: Image Profile -->
    <div class="w-20 lg:w-28 aspect-[3/4] flex-shrink-0 bg-aura-onyx overflow-hidden rounded-sm shadow-2xl relative">
        @if(isset($details['image']))
            <img src="{{ asset('images/' . $details['image']) }}" alt="{{ $details['name'] }}" loading="lazy" class="w-full h-full object-cover grayscale-[0.2] transition-all duration-1000 group-hover:grayscale-0">
        @endif
        <div class="absolute inset-0 ring-1 ring-inset ring-white/5"></div>
    </div>
    
    <!-- CENTER: Name + Counter Stack -->
    <div class="flex-1 flex flex-col justify-start py-1">
        <div class="space-y-1 mb-6">
            <h4 class="text-[12px] lg:text-[14px] uppercase tracking-[0.3em] font-display italic text-aura-soft leading-relaxed">{{ $details['name'] }}</h4>
            <span class="text-[10px] text-aura-gold/40 tracking-[0.2em] font-light">{{ $details['quantity'] }} × ${{ number_format($details['price'], 2) }}</span>
        </div>

        <!-- Integrated Quantity Counter (Below Name) -->
        <div class="mt-auto">
            <form action="{{ route('cart.update') }}" method="POST" class="ajax-cart-update-form flex items-center bg-white/[0.02] border border-white/5 rounded-sm p-1 max-w-fit" data-silent="true">
                @csrf
                <input type="hidden" name="id" value="{{ $id }}">
                <input type="hidden" name="qty_action" value="">
                
                <button type="submit" onclick="this.form.qty_action.value='decrease'" class="decrease-btn w-9 h-9 flex items-center justify-center text-[10px] text-aura-soft/30 hover:text-aura-gold transition-colors" {{ $details['quantity'] <= 1 ? 'disabled' : '' }}>—</button>
                <span class="item-quantity text-[11px] font-bold tracking-widest text-aura-soft px-4">{{ $details['quantity'] }}</span>
                <button type="submit" onclick="this.form.qty_action.value='increase'" class="w-9 h-9 flex items-center justify-center text-[10px] text-aura-soft/30 hover:text-aura-gold transition-colors">+</button>
            </form>
        </div>
    </div>
    
    <!-- RIGHT: Remove + Price -->
    <div class="flex flex-col justify-between items-end text-right py-1">
        <!-- Remove (Right Side, Top) -->
        <form action="{{ route('cart.remove') }}" method="POST" class="ajax-cart-remove-form" data-silent="true">
            @csrf
            <input type="hidden" name="id" value="{{ $id }}">
            <button type="submit" class="flex items-center justify-center p-2 text-white/10 hover:text-red-400/60 transition-all duration-500 group/remove">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                    <path d="M18 6L6 18M6 6l12 12"></path>
                </svg>
            </button>
        </form>

        <!-- Price (Right Side, Below Remove) -->
        <div class="space-y-1">
            <span class="block text-[8px] uppercase tracking-[0.4em] text-aura-gold/20">Subtotal</span>
            <span class="item-total text-sm lg:text-lg font-display italic text-aura-soft tracking-wider">${{ number_format($details['price'] * $details['quantity'], 2) }}</span>
        </div>
    </div>
</div>
@endforeach
</div>
@else
<div class="h-96 flex flex-col items-center justify-center px-6 text-center">
    <div class="mb-12 relative">
        <div class="absolute inset-0 bg-aura-gold/5 rounded-full blur-[80px] animate-pulse"></div>
        <svg class="w-12 h-12 text-aura-gold/20 relative" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.5">
            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4H6z" />
            <path d="M3 6h18M16 10a4 4 0 01-8 0" />
        </svg>
    </div>
    <h3 class="font-display text-lg uppercase tracking-[0.5em] text-aura-gold/40 mb-4 italic">Empty Bag</h3>
    <p class="text-[9px] uppercase tracking-[0.3em] text-aura-soft/20 leading-loose max-w-[200px] mb-12">Discover our exceptional creations</p>
    <button onclick="toggleCart()" class="px-12 py-4 border border-aura-gold/20 text-[9px] uppercase tracking-[0.4em] text-aura-gold/60 hover:bg-aura-gold hover:text-aura-dark transition-all duration-700">Explore</button>
</div>
@endif