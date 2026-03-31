@extends('layouts.admin')

@section('content')
<section class="h-full p-10 lg:p-16 w-full relative">
    <div class="max-w-3xl mx-auto">
        <header class="mb-16 reveal opacity-0">
            <h1 class="font-display text-5xl italic text-aura-soft">New Masterpiece</h1>
            <div class="h-[1px] bg-gradient-to-r from-aura-gold/40 to-transparent w-32 mt-6"></div>
        </header>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-12 reveal opacity-0">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div class="col-span-2 group">
                    <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50 group-focus-within:opacity-100 transition-opacity">Product Name</label>
                    <input type="text" name="name" placeholder="e.g. Minimalist Gold Ring" class="w-full bg-transparent border-b border-white/10 py-4 text-sm focus:border-aura-gold outline-none transition-all font-light placeholder:text-white/5" required>
                </div>

                <div class="col-span-2 md:col-span-1 group">
                    <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50 group-focus-within:opacity-100 transition-opacity">Price ($)</label>
                    <input type="number" name="price" step="0.01" placeholder="0.00" class="w-full bg-transparent border-b border-white/10 py-4 text-sm focus:border-aura-gold outline-none transition-all font-light placeholder:text-white/5" required>
                </div>

                <div class="col-span-2 md:col-span-1 group">
                    <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50 group-focus-within:opacity-100 transition-opacity">Collection</label>
                    @php
                        $categoryOptions = $categories->map(function($cat) {
                            return ['value' => $cat->id, 'label' => $cat->name];
                        })->toArray();
                    @endphp
                    <x-custom-select name="category_id" :options="$categoryOptions" placeholder="Select a collection" />
                </div>

                <div class="col-span-2 md:col-span-1">
                    <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-4 block opacity-50">Visual Asset</label>
                    <div class="relative group">
                        <input type="file" name="image" id="image-upload" class="hidden" accept="image/*" required>
                        <label for="image-upload" class="flex items-center justify-center border border-dashed border-white/10 py-4 px-6 cursor-pointer group-hover:border-aura-gold/40 transition-all italic text-[10px] tracking-widest opacity-40 group-hover:opacity-100">
                            Select Cinematic Image
                        </label>
                    </div>
                </div>

                <div class="col-span-2 group">
                    <label class="text-[9px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50 group-focus-within:opacity-100 transition-opacity">Product Story</label>
                    <textarea name="description" rows="3" placeholder="Describe the soul of this piece..." class="w-full bg-transparent border-b border-white/10 py-4 text-sm focus:border-aura-gold outline-none transition-all font-light placeholder:text-white/5"></textarea>
                </div>
            </div>

            <div class="flex items-center gap-10 pt-12">
                <x-luxury-button type="submit">
                    Publish to Boutique
                </x-luxury-button>
                <a href="{{ route('admin.products') }}" class="text-[9px] uppercase tracking-[0.4em] opacity-30 hover:opacity-100 transition-all border-b border-transparent hover:border-white/20 pb-1">Cancel / Back</a>
            </div>
        </form>
    </div>
</section>

<script>
    window.initAura = () => {
        gsap.to(".reveal", { opacity: 1, y: 0, duration: 1.5, ease: "expo.out", stagger: 0.2 });
    };
    
    document.getElementById('image-upload').onchange = function() {
        const label = document.querySelector('label[for="image-upload"]');
        label.innerText = this.files[0].name;
        label.classList.add('text-aura-gold');
    };
</script>
@endsection