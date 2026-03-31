@props(['product'])

<div class="product-card group opacity-0 translate-y-20">
    <a href="{{ route('products.show', $product->id) }}" class="block relative aspect-[4/5] overflow-hidden bg-aura-onyx mb-8 shadow-2xl cursor-pointer">
        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover grayscale transition-all duration-700 ease-out group-hover:grayscale-0 group-hover:scale-[1.03]">
        <div class="absolute inset-0 bg-aura-dark/40 opacity-0 group-hover:opacity-100 transition-all duration-700 flex items-center justify-center backdrop-blur-[3px]">
            <form action="{{ route('cart.add') }}" method="POST" class="ajax-cart-form z-10" data-product-name="{{ $product->name }}" onclick="event.stopPropagation(); event.preventDefault(); if(!this.dataset.submitting || this.dataset.submitting === 'false') this.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="button" onclick="this.closest('form').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));" class="bg-aura-soft text-aura-dark px-10 py-5 text-[10px] uppercase tracking-[0.4em] font-bold transform translate-y-12 group-hover:translate-y-0 transition-all duration-700 hover:bg-aura-gold hover:text-white shadow-2xl">
                    Add to Bag
                </button>
            </form>
        </div>
    </a>
    <div class="flex justify-between items-start px-2">
        <div class="space-y-3">
            <a href="{{ route('products.show', $product->id) }}" class="hover:opacity-70 transition-opacity">
                <h3 class="text-[13px] uppercase tracking-[0.3em] font-medium text-aura-soft group-hover:text-aura-gold transition-colors duration-500 italic">{{ $product->name }}</h3>
            </a>
            <p class="text-[9px] text-aura-gold uppercase tracking-[0.3em] font-light">
                @if(is_object($product->category))
                    {{ $product->category->name }}
                @elseif(is_array($product->category))
                    {{ $product->category['name'] ?? 'Object' }}
                @else
                    {{ $product->category ?? 'Collection' }}
                @endif
            </p>
        </div>
        <div class="flex flex-col items-end gap-2">
            <span class="text-xs font-light tracking-widest text-aura-soft/80">${{ number_format($product->price, 2) }}</span>
            <div class="flex gap-0.5 mt-1">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-2 h-2 {{ $i <= ($product->rating ?? 5) ? 'text-aura-gold' : 'text-white/10' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                @endfor
            </div>
            <div class="w-4 h-[1px] bg-aura-gold/30 mt-2"></div>
        </div>
    </div>
</div>
