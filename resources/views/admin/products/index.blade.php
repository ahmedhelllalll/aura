@extends('layouts.admin')

@section('content')
<section class="h-full p-10 lg:p-16 w-full">
    <div class="max-w-7xl mx-auto">
        
        <header class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 reveal opacity-0">
            <div>
                <h2 class="font-display text-4xl lg:text-5xl italic text-aura-soft mb-2">Product Catalog</h2>
                <p class="text-[10px] uppercase tracking-[0.3em] text-aura-gold/50">Manage inventory and collections</p>
            </div>
            
            <a href="{{ route('admin.products.create') }}" class="text-[9px] border border-aura-gold/30 px-8 py-3 uppercase tracking-[0.3em] hover:bg-aura-gold hover:text-white transition-all duration-500 shrink-0">
                + Add New Product
            </a>
        </header>

        <div class="mb-10 reveal opacity-0" style="transition-delay: 0.1s">
            <form action="{{ route('admin.products') }}" method="GET" class="flex gap-4 max-w-xl">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." 
                       class="w-full bg-aura-onyx/30 backdrop-blur-sm border border-white/10 px-6 py-3 text-[10px] uppercase tracking-[0.2em] focus:border-aura-gold focus:outline-none transition-colors text-white placeholder:text-white/20">
                <button type="submit" class="bg-white/5 hover:bg-white/10 border border-white/10 px-8 py-3 text-[9px] uppercase tracking-[0.3em] transition-colors">
                    Filter
                </button>
            </form>
        </div>

        <div class="overflow-x-auto shadow-2xl reveal opacity-0" style="transition-delay: 0.2s">
            <table class="w-full text-left border-collapse bg-aura-onyx/20 backdrop-blur-xl">
                <thead>
                    <tr class="border-b border-white/10 text-[9px] uppercase tracking-[0.3em] opacity-40">
                        <th class="py-6 px-6">Product</th>
                        <th class="py-6 px-6">Collection</th>
                        <th class="py-6 px-6 text-right">Price</th>
                        <th class="py-6 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-xs tracking-widest font-light text-left">
                    @forelse($products as $product)
                        <tr class="border-b border-white/5 hover:bg-white/[0.02] transition-colors group">
                            <td class="py-6 px-6 text-left flex items-center gap-6">
                                <div class="w-12 h-16 bg-aura-onyx overflow-hidden border border-white/5 shrink-0">
                                    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <span class="text-aura-soft uppercase block text-[10px] tracking-[0.2em] mb-1">{{ $product->name }}</span>
                                    <span class="opacity-30 text-[8px]">{{ Str::limit($product->description, 40) }}</span>
                                </div>
                            </td>
                            <td class="py-6 px-6 text-aura-gold/80 uppercase text-[9px] tracking-[0.2em]">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </td>
                            <td class="py-6 px-6 text-aura-soft text-right text-[11px]">
                                ${{ number_format($product->price, 2) }}
                            </td>
                            <td class="py-6 px-6 text-right">
                                <div class="flex items-center justify-end gap-4 opacity-50 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="text-[9px] uppercase tracking-[0.2em] hover:text-aura-gold transition-colors">Edit</a>
                                    
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('WARNING: Are you sure you wish to permanently delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[9px] uppercase tracking-[0.2em] hover:text-red-400 transition-colors">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-16 text-center text-[10px] uppercase tracking-[0.4em] text-white/30 italic">
                                No products found in the catalog.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-10 mb-20 reveal opacity-0" style="transition-delay: 0.3s">
            {{ $products->links('pagination::tailwind') }}
        </div>
        
    </div>
</section>
@endsection
