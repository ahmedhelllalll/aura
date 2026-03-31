@extends('layouts.admin')

@section('content')
<section class="h-full p-10 lg:p-16 w-full relative">
    <div class="max-w-6xl mx-auto">
        <header class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 reveal opacity-0">
            <div>
                <a href="{{ route('admin.orders') }}" class="text-[8px] uppercase tracking-[0.4em] text-aura-gold/50 hover:text-aura-gold mb-4 inline-flex items-center gap-2 transition-colors">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Orders
                </a>
                <h2 class="font-display text-4xl lg:text-5xl italic text-aura-soft mb-2">Order #{{ $order->order_number }}</h2>
                <p class="text-[10px] uppercase tracking-[0.3em] text-white/40">Placed on {{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
            </div>
            
            <form action="{{ route('admin.order.status', $order->id) }}" method="POST" class="flex items-center gap-4 bg-aura-onyx/40 backdrop-blur-sm border border-white/10 p-4">
                @csrf
                <label class="text-[8px] uppercase tracking-[0.4em] text-aura-gold/50">Status:</label>
                @php
                    $statusOptions = [
                        ['value' => 'pending', 'label' => 'Pending Action'],
                        ['value' => 'processing', 'label' => 'Processing'],
                        ['value' => 'shipped', 'label' => 'Shipped'],
                        ['value' => 'delivered', 'label' => 'Delivered'],
                    ];
                @endphp
                <div class="w-48">
                    <x-custom-select name="status" :options="$statusOptions" :selected="$order->status" placeholder="Status" />
                </div>
                <button type="submit" class="bg-aura-gold/10 hover:bg-aura-gold text-aura-gold hover:text-aura-dark border border-aura-gold/30 px-6 py-3 text-[9px] uppercase tracking-[0.3em] font-bold transition-colors">
                    Update
                </button>
            </form>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 reveal opacity-0" style="transition-delay: 0.1s">
            
            {{-- Left Column: Delivery & Customer --}}
            <div class="lg:col-span-1 space-y-8">
                <div class="p-8 border border-white/5 bg-aura-onyx/20 backdrop-blur-md">
                    <h3 class="text-[10px] uppercase tracking-[0.4em] text-aura-gold mb-6 border-b border-white/5 pb-4">Customer Details</h3>
                    <div class="space-y-4 text-xs font-light text-white/70">
                        <div>
                            <span class="block text-[8px] uppercase tracking-widest text-white/30 mb-1">Name</span>
                            <span class="uppercase tracking-widest">{{ $order->first_name }} {{ $order->last_name }}</span>
                        </div>
                        <div>
                            <span class="block text-[8px] uppercase tracking-widest text-white/30 mb-1">Email</span>
                            <span>{{ $order->email }}</span>
                        </div>
                        <div>
                            <span class="block text-[8px] uppercase tracking-widest text-white/30 mb-1">Phone</span>
                            <span>{{ $order->phone ?? 'Not provided' }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-8 border border-white/5 bg-aura-onyx/20 backdrop-blur-md">
                    <h3 class="text-[10px] uppercase tracking-[0.4em] text-aura-gold mb-6 border-b border-white/5 pb-4">Shipping Address</h3>
                    <div class="space-y-2 text-xs font-light text-white/80 leading-relaxed uppercase tracking-widest">
                        <p>{{ $order->address }}</p>
                        <p>{{ $order->city }}</p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Cart Items --}}
            <div class="lg:col-span-2">
                <div class="p-10 border border-white/5 bg-aura-onyx/20 backdrop-blur-md">
                    <h3 class="text-[10px] uppercase tracking-[0.4em] text-aura-gold mb-8 border-b border-white/5 pb-4">Purchased Pieces</h3>
                    
                    <div class="space-y-6">
                        @php
                            $items = json_decode($order->items, true) ?? [];
                        @endphp
                        
                        @if(count($items) > 0)
                            @foreach($items as $id => $item)
                            <div class="flex items-center gap-6 p-4 bg-white/[0.02] border border-white/5 group">
                                <div class="w-16 h-20 bg-aura-onyx shrink-0">
                                    @if(isset($item['image']))
                                        <img src="{{ asset('images/' . $item['image']) }}" alt="Product" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                                    @else
                                        <div class="w-full h-full border border-dashed border-white/10 flex items-center justify-center">
                                            <span class="text-[8px] text-white/20">NO IMG</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-[10px] uppercase tracking-[0.3em] text-aura-soft mb-1">{{ $item['name'] ?? 'Unknown Item' }}</h4>
                                    <p class="text-[9px] text-white/40 tracking-widest">QTY: {{ $item['quantity'] ?? 1 }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-[12px] text-aura-soft tracking-wider">${{ number_format(floatval(str_replace(',', '', $item['price'] ?? 0)) * ($item['quantity'] ?? 1), 2) }}</span>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="py-12 text-center border border-dashed border-white/5">
                                <p class="text-[9px] uppercase tracking-[0.4em] text-white/30">No items recorded in this order.</p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-12 border-t border-white/5 pt-8 flex justify-between items-center">
                        <span class="text-[10px] uppercase tracking-[0.5em] text-aura-gold/60">Total Value</span>
                        <span class="font-display text-4xl italic text-aura-gold">${{ number_format($order->total_price, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
