@extends('layouts.admin')

@section('content')
<section class="h-full p-10 lg:p-16 w-full relative">
    <div class="max-w-2xl mx-auto">
        <header class="mb-16 reveal opacity-0">
            <h1 class="font-display text-4xl lg:text-5xl italic text-aura-soft">Rename Collection</h1>
            <div class="h-[1px] bg-gradient-to-r from-aura-gold/40 to-transparent w-32 mt-6"></div>
        </header>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-12 reveal opacity-0 border border-white/5 bg-aura-onyx/30 backdrop-blur-xl p-10 shadow-2xl">
            @csrf
            @method('PUT')
            
            <div class="group">
                <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50 group-focus-within:opacity-100 transition-opacity">Collection Name</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full bg-transparent border-b border-white/10 py-4 text-sm focus:border-aura-gold outline-none transition-all font-light placeholder:text-white/5 text-white" required>
                <p class="text-[8px] uppercase tracking-[0.2em] text-white/30 mt-3 italic">The URL slug will automatically re-generate to match the new nomenclature cleanly.</p>
            </div>

            <div class="flex items-center gap-10 pt-8 border-t border-white/5">
                <x-luxury-button type="submit">
                    Save Changes
                </x-luxury-button>
                <a href="{{ route('admin.categories') }}" class="text-[9px] uppercase tracking-[0.4em] opacity-30 hover:opacity-100 text-white transition-all border-b border-transparent hover:border-white/20 pb-1">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection
