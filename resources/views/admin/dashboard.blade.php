@extends('layouts.admin')

@section('content')
    <section class="h-full p-10 lg:p-16 w-full">
        <div class="max-w-7xl mx-auto">
            <header class="mb-16 reveal opacity-0 flex flex-col md:flex-row justify-between items-start md:items-end gap-10">
                <div>
                    <h2 class="font-display text-4xl lg:text-5xl italic text-aura-soft mb-2">Operational Overview</h2>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-aura-gold/50">Real-time boutique metrics</p>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full text-left mb-16 reveal opacity-0" style="transition-delay: 0.1s">
                <div class="p-10 border border-white/5 bg-aura-onyx/30 backdrop-blur-sm relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-aura-gold/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <p class="text-[9px] uppercase tracking-[0.4em] opacity-40 mb-4 text-left relative z-10">Total Revenue</p>
                    <h3 class="font-display text-4xl italic text-aura-gold text-left relative z-10 drop-shadow-[0_0_15px_rgba(212,175,55,0.2)]">${{ number_format($stats['total_revenue'], 2) }}</h3>
                </div>
                <div class="p-10 border border-white/5 bg-aura-onyx/30 backdrop-blur-sm relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <p class="text-[9px] uppercase tracking-[0.4em] opacity-40 mb-4 text-left relative z-10">Active Orders</p>
                    <h3 class="font-display text-4xl italic text-aura-soft text-left relative z-10">{{ $stats['orders_count'] }}</h3>
                </div>
                <div class="p-10 border border-white/5 bg-aura-onyx/30 backdrop-blur-sm relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-tl from-red-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <p class="text-[9px] uppercase tracking-[0.4em] opacity-40 mb-4 text-left relative z-10">Pending Action</p>
                    <h3 class="font-display text-4xl italic text-white/80 text-left relative z-10">{{ $stats['pending_orders'] }}</h3>
                </div>
            </div>

            <div class="reveal opacity-0" style="transition-delay: 0.3s">
                <div class="flex justify-between items-end mb-10">
                    <div class="text-left">
                        <h2 class="font-display text-4xl italic text-left">Recent Orders</h2>
                        <div class="w-20 h-[1px] bg-aura-gold/20 mt-4"></div>
                    </div>
                    <a href="{{ route('admin.products.create') }}"
                        class="text-[9px] border border-aura-gold/30 px-8 py-3 uppercase tracking-[0.3em] hover:bg-aura-gold hover:text-white transition-all duration-500">
                        + Add New Product
                    </a>
                </div>

                <div class="overflow-x-auto shadow-2xl">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-white/5 text-[10px] uppercase tracking-[0.3em] opacity-40">
                                <th class="py-6 px-4">Order ID</th>
                                <th class="py-6 px-4">Customer</th>
                                <th class="py-6 px-4">Status</th>
                                <th class="py-6 px-4 text-right">Total</th>
                                <th class="py-6 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs tracking-widest font-light text-left">
                            @foreach($orders as $order)
                                <tr class="border-b border-white/5 hover:bg-white/[0.02] transition-colors group">
                                    <td class="py-8 px-4 text-aura-gold italic text-left">{{ $order->order_number }}</td>
                                    <td class="py-8 px-4 text-left">
                                        <div class="flex flex-col gap-1 text-left">
                                            <span class="text-aura-soft uppercase text-left">{{ $order->first_name }} {{ $order->last_name }}</span>
                                            <span class="opacity-30 text-[9px] text-left">{{ $order->email }}</span>
                                        </div>
                                    </td>
                                    <td class="py-8 px-4">
                                        <span class="px-4 py-1 border border-aura-gold/20 text-[9px] uppercase text-aura-gold">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="py-8 px-4 text-aura-soft text-right">${{ number_format($order->total_price, 2) }}</td>
                                    <td class="py-8 px-4 text-right">
                                        <form action="{{ route('admin.order.status', $order->id) }}" method="POST">
                                            @csrf
                                            @php
                                                $statusOptions = [
                                                    ['value' => 'pending', 'label' => 'Pending'],
                                                    ['value' => 'processing', 'label' => 'Processing'],
                                                    ['value' => 'shipped', 'label' => 'Shipped'],
                                                    ['value' => 'delivered', 'label' => 'Delivered'],
                                                ];
                                            @endphp
                                            <div onchange="this.closest('form').submit()">
                                                <x-custom-select name="status" :options="$statusOptions" :selected="$order->status" placeholder="Status" />
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <script>
        window.initAura = () => {
            gsap.to(".reveal", { opacity: 1, y: 0, duration: 1.5, ease: "expo.out", stagger: 0.2 });
        };
    </script>
@endsection