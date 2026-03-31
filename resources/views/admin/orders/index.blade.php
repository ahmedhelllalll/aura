@extends('layouts.admin')

@section('content')
<section class="h-full p-10 lg:p-16 w-full relative">
    <div class="max-w-7xl mx-auto">
        <header class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 reveal opacity-0">
            <div>
                <h2 class="font-display text-4xl lg:text-5xl italic text-aura-soft mb-2">Order Management</h2>
                <p class="text-[10px] uppercase tracking-[0.3em] text-aura-gold/50">Fulfillment operations</p>
            </div>
        </header>

        <div class="mb-10 reveal opacity-0 flex flex-col md:flex-row gap-6 items-end" style="transition-delay: 0.1s">
            <form action="{{ route('admin.orders') }}" method="GET" class="flex flex-1 gap-4 w-full">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ID, Name..." 
                       class="w-full max-w-sm bg-aura-onyx/30 backdrop-blur-sm border border-white/10 px-6 py-3 text-[10px] uppercase tracking-[0.2em] focus:border-aura-gold focus:outline-none transition-colors text-white placeholder:text-white/20">
                
                <div class="w-48">
                    @php
                        $filterOptions = [
                            ['value' => 'all', 'label' => 'All Status'],
                            ['value' => 'pending', 'label' => 'Pending'],
                            ['value' => 'processing', 'label' => 'Processing'],
                            ['value' => 'shipped', 'label' => 'Shipped'],
                            ['value' => 'delivered', 'label' => 'Delivered'],
                        ];
                    @endphp
                    <select name="status" class="w-full bg-aura-onyx backdrop-blur-sm border border-white/10 px-6 py-3 text-[10px] uppercase tracking-[0.2em] focus:border-aura-gold focus:outline-none transition-colors text-white appearance-none cursor-pointer">
                        @foreach($filterOptions as $option)
                            <option value="{{ $option['value'] }}" {{ request('status') === $option['value'] ? 'selected' : '' }}>{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="bg-white/5 hover:bg-white/10 border border-white/10 px-8 py-3 text-[9px] uppercase tracking-[0.3em] transition-colors">
                    Filter
                </button>
            </form>
        </div>

        <div class="overflow-x-auto shadow-2xl reveal opacity-0" style="transition-delay: 0.2s">
            <table class="w-full text-left border-collapse bg-aura-onyx/20 backdrop-blur-xl">
                <thead>
                    <tr class="border-b border-white/10 text-[9px] uppercase tracking-[0.3em] opacity-40">
                        <th class="py-6 px-6">Order Ref</th>
                        <th class="py-6 px-6">Customer</th>
                        <th class="py-6 px-6 text-center">Status</th>
                        <th class="py-6 px-6 text-right">Value</th>
                        <th class="py-6 px-6 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="text-xs tracking-widest font-light text-left">
                    @forelse($orders as $order)
                        <tr class="border-b border-white/5 hover:bg-white/[0.02] transition-colors group text-[10px]">
                            <td class="py-8 px-6 text-aura-gold italic tracking-widest">{{ $order->order_number }}</td>
                            <td class="py-8 px-6">
                                <span class="text-aura-soft uppercase block mb-1">{{ $order->first_name }} {{ $order->last_name }}</span>
                                <span class="opacity-30 text-[9px] lowercase tracking-normal">{{ $order->email }}</span>
                            </td>
                            <td class="py-8 px-6 text-center">
                                @php
                                    $statusConfig = [
                                        'pending' => 'border-white/20 text-white/50',
                                        'processing' => 'border-aura-gold/40 text-aura-gold',
                                        'shipped' => 'border-blue-400/40 text-blue-400',
                                        'delivered' => 'border-green-400/40 text-green-400',
                                    ];
                                    $cssClass = $statusConfig[$order->status] ?? 'border-white/20 text-white/50';
                                @endphp
                                <span class="px-4 py-2 border {{ $cssClass }} text-[8px] uppercase tracking-[0.3em] inline-block w-28 text-center bg-white/[0.02]">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="py-8 px-6 text-aura-soft text-right tracking-[0.2em] font-medium text-[11px]">
                                ${{ number_format($order->total_price, 2) }}
                            </td>
                            <td class="py-8 px-6 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center gap-2 opacity-50 hover:opacity-100 hover:text-aura-gold transition-colors uppercase text-[9px] tracking-[0.3em]">
                                    Review <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center text-[10px] uppercase tracking-[0.4em] text-white/30 italic">
                                No orders matching criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-10 mb-20 reveal opacity-0" style="transition-delay: 0.3s">
            {{ $orders->withQueryString()->links('pagination::tailwind') }}
        </div>
        
    </div>
</section>
@endsection
