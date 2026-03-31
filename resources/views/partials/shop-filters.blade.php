<!-- Category Filter -->
<div class="space-y-8">
    <h3 class="text-[11px] uppercase tracking-[0.5em] text-aura-gold font-bold">Collection</h3>
    <div class="grid {{ isset($mobile) ? 'grid-cols-2' : 'grid-cols-1' }} gap-x-5 gap-y-4">
        <label class="flex items-center gap-4 group cursor-pointer">
            <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()" class="hidden">
            <span class="w-2 h-2 rounded-full border border-aura-gold/30 transition-all duration-500 {{ !request('category') ? 'bg-aura-gold scale-125' : 'group-hover:border-aura-gold' }}"></span>
            <span class="text-[10px] uppercase tracking-[0.2em] {{ !request('category') ? 'text-aura-soft' : 'text-aura-soft/40 group-hover:text-aura-soft/70' }} transition-colors">All Pieces</span>
        </label>
        @foreach($categories as $cat)
        <label class="flex items-center gap-4 group cursor-pointer">
            <input type="radio" name="category" value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'checked' : '' }} onchange="this.form.submit()" class="hidden">
            <span class="w-2 h-2 rounded-full border border-aura-gold/30 transition-all duration-500 {{ request('category') == $cat->slug ? 'bg-aura-gold scale-125' : 'group-hover:border-aura-gold' }}"></span>
            <span class="text-[10px] uppercase tracking-[0.2em] {{ request('category') == $cat->slug ? 'text-aura-soft' : 'text-aura-soft/40 group-hover:text-aura-soft/70' }} transition-colors">{{ $cat->name }}</span>
        </label>
        @endforeach
    </div>
</div>

<!-- Price Range -->
<div class="space-y-8">
    <h3 class="text-[11px] uppercase tracking-[0.5em] text-aura-gold font-bold">Investment</h3>
    <div class="grid grid-cols-2 gap-4">
        <div class="space-y-2">
            <span class="text-[8px] uppercase tracking-widest opacity-30">Minimum</span>
            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0" class="w-full bg-white/[0.02] border border-white/10 rounded-sm p-4 text-[10px] tracking-widest text-aura-soft focus:border-aura-gold outline-none transition-all">
        </div>
        <div class="space-y-2">
            <span class="text-[8px] uppercase tracking-widest opacity-30">Maximum</span>
            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Infinity" class="w-full bg-white/[0.02] border border-white/10 rounded-sm p-4 text-[10px] tracking-widest text-aura-soft focus:border-aura-gold outline-none transition-all">
        </div>
    </div>
</div>

<!-- Rating -->
<div class="space-y-8">
    <h3 class="text-[11px] uppercase tracking-[0.5em] text-aura-gold font-bold">Rating</h3>
    <div class="space-y-4">
        @foreach([4.5, 4, 3] as $rate)
        <label class="flex items-center gap-4 group cursor-pointer">
            <input type="radio" name="rating" value="{{ $rate }}" {{ request('rating') == $rate ? 'checked' : '' }} onchange="this.form.submit()" class="hidden">
            <div class="flex gap-1">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-3 h-3 {{ $i <= $rate ? 'text-aura-gold' : 'text-white/10' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                @endfor
            </div>
            <span class="text-[9px] uppercase tracking-widest {{ request('rating') == $rate ? 'text-aura-soft' : 'text-aura-soft/30' }} transition-colors">& up</span>
        </label>
        @endforeach
    </div>
</div>

<!-- Stock -->
<label class="flex items-center gap-4 group cursor-pointer">
    <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }} onchange="this.form.submit()" class="hidden">
    <div class="w-10 h-5 bg-white/5 border border-white/10 rounded-full relative transition-all duration-500 overflow-hidden {{ request('in_stock') ? 'border-aura-gold' : '' }}">
        <div class="absolute top-1 left-1 w-3 h-3 rounded-full bg-aura-gold/40 transition-all duration-700 {{ request('in_stock') ? 'translate-x-5 bg-aura-gold shadow-[0_0_10px_#D4AF37]' : '' }}"></div>
    </div>
    <span class="text-[10px] uppercase tracking-[0.2em] {{ request('in_stock') ? 'text-aura-soft' : 'text-aura-soft/40 group-hover:text-aura-soft/70' }} transition-colors">Available Only</span>
</label>

<div class="pt-8 border-t border-white/5">
    <button type="submit" class="w-full bg-aura-gold text-white py-5 text-[9px] uppercase tracking-[0.4em] font-bold hover:bg-white hover:text-aura-dark transition-all duration-700 shadow-xl">
        Apply Criteria
    </button>
    <a href="{{ route('shop.index') }}" class="block text-center mt-6 text-[8px] uppercase tracking-[0.4em] opacity-30 hover:opacity-100 transition-opacity italic">Clear All Filters —</a>
</div>
