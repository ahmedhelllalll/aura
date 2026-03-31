@extends('layouts.admin')

@section('content')
<section class="h-full p-10 lg:p-16 w-full relative">
    <div class="max-w-4xl mx-auto">
        <header class="mb-16 reveal opacity-0">
            <h1 class="font-display text-4xl lg:text-5xl italic text-aura-soft">Refine Masterpiece</h1>
            <div class="h-[1px] bg-gradient-to-r from-aura-gold/40 to-transparent w-32 mt-6"></div>
        </header>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-12 reveal opacity-0">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12">
                
                {{-- Left side: Image preview --}}
                <div class="col-span-1 border border-white/5 bg-aura-onyx/20 backdrop-blur p-4 pb-8 md:col-span-4 h-max">
                     <p class="text-[8px] uppercase tracking-[0.3em] text-aura-gold mb-6 block opacity-50 text-center">Current Asset</p>
                     <img src="{{ asset('images/' . $product->image) }}" alt="Preview" class="w-full h-auto object-cover mb-6 grayscale hover:grayscale-0 transition-all duration-700">
                     
                     <div class="relative group mt-4">
                        <input type="file" name="image" id="image-upload" class="hidden" accept="image/*">
                        <label for="image-upload" class="flex items-center justify-center border border-dashed border-white/10 py-3 px-4 cursor-pointer group-hover:border-aura-gold/40 transition-all italic text-[9px] tracking-widest opacity-40 group-hover:opacity-100 text-center">
                            Upload New Image
                        </label>
                    </div>
                </div>

                {{-- Right side: Form Fields --}}
                <div class="col-span-1 md:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-12 h-max content-start">
                    <div class="col-span-2 group">
                        <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50 group-focus-within:opacity-100 transition-opacity">Product Name</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full bg-transparent border-b border-white/10 py-4 text-sm focus:border-aura-gold outline-none transition-all font-light placeholder:text-white/5 text-white" required>
                    </div>

                    <div class="col-span-2 md:col-span-1 group">
                        <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50 group-focus-within:opacity-100 transition-opacity">Price ($)</label>
                        <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}" class="w-full bg-transparent border-b border-white/10 py-4 text-sm focus:border-aura-gold outline-none transition-all font-light placeholder:text-white/5 text-white" required>
                    </div>

                    <div class="col-span-2 md:col-span-1 group">
                        <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50 group-focus-within:opacity-100 transition-opacity">Collection</label>
                        @php
                            $categoryOptions = $categories->map(function($cat) {
                                return ['value' => $cat->id, 'label' => $cat->name];
                            })->toArray();
                        @endphp
                        <x-custom-select name="category_id" :options="$categoryOptions" :selected="$product->category_id" placeholder="Select a collection" />
                    </div>

                    <div class="col-span-2 group">
                        <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50 group-focus-within:opacity-100 transition-opacity">Product Story</label>
                        <textarea name="description" rows="5" class="w-full bg-transparent border-b border-white/10 py-4 text-sm focus:border-aura-gold outline-none transition-all font-light placeholder:text-white/5 text-white" required>{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-10 pt-8 border-t border-white/5">
                <x-luxury-button type="submit">
                    Save Changes
                </x-luxury-button>
                <a href="{{ route('admin.products') }}" class="text-[9px] uppercase tracking-[0.4em] opacity-30 hover:opacity-100 text-white transition-all border-b border-transparent hover:border-white/20 pb-1">Cancel</a>
            </div>
        </form>
    </div>
</section>

<script>
    document.getElementById('image-upload').onchange = function() {
        if(this.files.length) {
            const label = document.querySelector('label[for="image-upload"]');
            label.innerText = 'Image selected: ' + this.files[0].name;
            label.classList.add('text-aura-gold', 'border-aura-gold');
        }
    };
</script>
@endsection
