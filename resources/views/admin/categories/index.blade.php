@extends('layouts.admin')

@section('content')
<section class="h-full p-10 lg:p-16 w-full relative" 
    x-data="{ 
        loading: false, 
        showConfirm: false, 
        targetId: null,
        targetName: '',
        confirmAction(id, name) {
            this.targetId = id;
            this.targetName = name;
            this.showConfirm = true;
        }
    }">

    <div x-show="loading" class="fixed inset-0 z-[200] bg-aura-dark/60 backdrop-blur-md flex items-center justify-center" style="display: none;" x-cloak>
        <div class="flex flex-col items-center gap-6">
            <div class="w-12 h-[1px] bg-aura-gold animate-pulse"></div>
            <p class="text-[8px] uppercase tracking-[0.8em] text-aura-gold animate-pulse">Processing</p>
        </div>
    </div>

    <div x-show="showConfirm" class="fixed inset-0 z-[120] flex items-center justify-center px-6" style="display: none;">
        <div @click="showConfirm = false" class="absolute inset-0 bg-aura-dark/80 backdrop-blur-sm"></div>
        <div class="relative bg-aura-onyx border border-white/5 p-12 max-w-md w-full shadow-2xl text-center">
            <p class="text-[9px] uppercase tracking-[0.5em] text-aura-gold mb-4 text-center">Security Check</p>
            <h3 class="font-display text-2xl italic text-white text-center mb-8">Archive <span x-text="targetName" class="text-aura-soft"></span>?</h3>
            <div class="flex gap-4">
                <button type="button" @click="showConfirm = false" class="flex-1 py-4 text-[9px] uppercase tracking-[0.3em] border border-white/5 hover:bg-white/5 transition-all text-white">Cancel</button>
                <form :action="'/admin-aura/categories/destroy/' + targetId" method="POST" class="flex-1" @submit="loading = true; showConfirm = false">
                    @csrf 
                    @method('DELETE')
                    <button type="submit" class="w-full py-4 text-[9px] uppercase tracking-[0.3em] bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500 hover:text-white transition-all cursor-pointer">
                        Archive
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto">
        <header class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 reveal opacity-0">
            <div>
                <h1 class="font-display text-4xl lg:text-5xl italic text-aura-soft">Collections</h1>
                <p class="text-[10px] uppercase tracking-[0.3em] text-aura-gold/50 mt-2">Inventory Categorization</p>
            </div>
        </header>

        <div class="mb-10 reveal opacity-0" style="transition-delay: 0.1s">
            <form action="{{ route('admin.categories') }}" method="GET" class="flex gap-4 max-w-xl">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search collections..." 
                       class="w-full bg-aura-onyx/30 backdrop-blur-sm border border-white/10 px-6 py-3 text-[10px] uppercase tracking-[0.2em] focus:border-aura-gold focus:outline-none transition-colors text-white placeholder:text-white/20">
                <button type="submit" class="bg-white/5 hover:bg-white/10 border border-white/10 px-8 py-3 text-[9px] uppercase tracking-[0.3em] transition-colors">
                    Filter
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 border-t border-white/5 pt-12 reveal opacity-0" style="transition-delay: 0.2s">
            <div class="lg:col-span-1">
                <form action="{{ route('admin.categories.store') }}" method="POST" @submit="loading = true">
                    @csrf
                    <div class="group mb-12">
                        <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50">New Collection</label>
                        <input type="text" name="name" placeholder="e.g. Royal Gold" class="w-full bg-transparent border-b border-white/10 py-4 text-sm focus:border-aura-gold outline-none transition-all duration-500 text-white" required>
                    </div>
                    
                    <button type="submit" class="relative w-full py-5 group bg-transparent border border-aura-gold/50 overflow-hidden transition-all duration-500 hover:shadow-[0_0_30px_rgba(212,175,55,0.4)] hover:bg-aura-gold">
                        <span class="relative text-[9px] uppercase tracking-[0.6em] font-bold text-aura-gold group-hover:text-aura-dark group-hover:tracking-[0.8em] transition-all duration-500">
                            Create Collection
                        </span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2">
                <div class="grid grid-cols-1 gap-4">
                    @forelse($categories as $category)
                    <div class="group flex justify-between items-center p-8 border border-white/5 bg-aura-onyx/20 backdrop-blur-sm hover:bg-white/[0.03] hover:border-aura-gold/20 transition-all duration-500">
                        <div class="text-left">
                            <h3 class="text-[10px] tracking-[0.4em] uppercase text-white/40 group-hover:text-white transition-all duration-500">{{ $category->name }}</h3>
                            <p class="text-[8px] uppercase tracking-widest text-aura-gold/60 mt-2 flex items-center gap-2">
                                <span class="w-1 h-1 bg-aura-gold rounded-full opacity-40"></span>
                                {{ $category->products_count }} Pieces
                            </p>
                        </div>
                        <div class="flex items-center gap-6">
                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                               class="text-[8px] uppercase tracking-[0.4em] text-white/30 hover:text-aura-gold hover:tracking-[0.6em] transition-all duration-500">
                                Edit
                            </a>
                            <button type="button" @click="confirmAction('{{ $category->id }}', '{{ $category->name }}')" 
                                    class="text-[8px] uppercase tracking-[0.4em] text-white/30 hover:text-red-500 hover:tracking-[0.6em] transition-all duration-500 cursor-pointer">
                                Archive
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="p-20 border border-dashed border-white/5 text-center opacity-20 bg-aura-onyx/10">
                        <p class="text-[9px] uppercase tracking-[0.4em] text-white">No collections found matching criteria</p>
                    </div>
                    @endforelse
                </div>
                
                <div class="mt-10">
                    {{ $categories->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection