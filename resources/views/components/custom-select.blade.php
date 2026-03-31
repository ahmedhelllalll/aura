@props(['options' => [], 'name', 'selected' => null, 'placeholder' => 'Select an option'])

<div x-data="{
        open: false,
        search: '',
        selected: '{{ $selected }}',
        options: {{ json_encode($options) }},
        get filteredOptions() {
            if (this.search === '') return this.options;
            return this.options.filter(i => i.label.toLowerCase().includes(this.search.toLowerCase()));
        },
        selectOption(value) {
            this.selected = value;
            this.open = false;
            this.$refs.hiddenInput.value = value;
            this.$refs.hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
        },
        get selectedLabel() {
            const opt = this.options.find(i => i.value == this.selected);
            return opt ? opt.label : '{{ $placeholder }}';
        }
    }"
    @click.away="open = false"
    class="relative w-full font-sans"
>
    <input type="hidden" name="{{ $name }}" x-ref="hiddenInput" :value="selected">

    <button @click="open = !open" type="button"
        class="flex items-center justify-between w-full px-4 py-4 text-sm tracking-widest uppercase transition-all duration-300 bg-transparent border-b outline-none border-white/10 text-aura-soft hover:border-aura-gold focus:border-aura-gold focus:outline-none">
        <span x-text="selectedLabel" :class="{'text-white/40': selectedLabel === '{{ $placeholder }}'}"></span>
        <svg class="w-4 h-4 transition-transform duration-300 text-aura-gold" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <div x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="absolute z-50 w-full mt-2 overflow-hidden shadow-luxury border border-white/5 bg-aura-onyx rounded-xl backdrop-blur-xl"
        style="display: none;">

        <div class="p-2 border-b border-white/10">
            <input x-model="search" type="text" placeholder="Search..."
                class="w-full px-3 py-2 text-sm bg-transparent outline-none text-aura-soft placeholder:text-white/20 focus:outline-none">
        </div>

        <ul class="max-h-60 overflow-y-auto custom-scrollbar p-1">
            <template x-for="option in filteredOptions" :key="option.value">
                <li @click="selectOption(option.value)"
                    class="px-4 py-3 text-sm tracking-wide transition-colors cursor-pointer text-aura-soft/80 hover:bg-white/5 hover:text-aura-gold rounded-lg"
                    :class="{'bg-aura-gold/10 text-aura-gold': selected == option.value}">
                    <span x-text="option.label"></span>
                </li>
            </template>
            <li x-show="filteredOptions.length === 0" class="px-4 py-3 text-sm text-center text-white/40">No results found</li>
        </ul>
    </div>
</div>
