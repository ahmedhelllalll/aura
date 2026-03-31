@extends('layouts.app')

@section('content')
<style> [x-cloak] { display: none !important; } </style>
<section class="min-h-screen pt-40 pb-20 px-4 lg:px-24 relative overflow-hidden bg-aura-dark/50" x-data="checkoutWizard()" x-cloak>
    {{-- Background Decorative Element --}}
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-aura-gold/5 rounded-full blur-[120px] -z-10 animate-pulse"></div>
    
    <!-- Processing Overlay -->
    <div x-show="isProcessing" 
         x-transition:enter="transition ease-out duration-700"
         x-transition:enter-start="opacity-0 backdrop-blur-none"
         x-transition:enter-end="opacity-100 backdrop-blur-xl" 
         class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-aura-dark/95 backdrop-blur-xl">
         <div class="relative w-24 h-24 flex items-center justify-center mb-8">
             <div class="absolute inset-0 border-[0.5px] border-aura-gold/20 rounded-full animate-ping"></div>
             <div class="absolute inset-2 border-[0.5px] border-aura-gold/40 border-t-transparent rounded-full animate-spin"></div>
             <svg class="w-6 h-6 text-aura-gold drop-shadow-[0_0_15px_rgba(212,175,55,0.6)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
             </svg>
         </div>
         <h2 class="font-display text-xl lg:text-3xl uppercase tracking-[0.5em] text-aura-soft italic animate-pulse shadow-black drop-shadow-lg">Authorizing</h2>
         <p class="text-[9px] uppercase tracking-[0.3em] text-aura-gold/60 mt-4 leading-loose shadow-black drop-shadow-md">Establishing secure connection</p>
    </div>

    <div class="max-w-7xl mx-auto">
        <header class="mb-16 overflow-hidden flex flex-col md:flex-row md:justify-between md:items-end gap-8">
            <div>
                <h1 class="font-display text-5xl lg:text-7xl italic text-aura-soft reveal opacity-0 translate-y-full">Checkout</h1>
                
                <!-- Dynamic Step Indicator -->
                <div class="flex items-center gap-4 mt-8 reveal opacity-0 translate-y-full" style="transition-delay: 0.1s">
                    <div class="flex items-center gap-2 transition-all duration-500" :class="step >= 1 ? 'opacity-100' : 'opacity-30'">
                        <div class="w-1.5 h-1.5 rounded-full transition-colors duration-500 shadow-[0_0_10px_currentColor]" :class="step >= 1 ? 'bg-aura-gold text-aura-gold' : 'bg-white/20 text-transparent'"></div>
                        <span class="text-[8px] uppercase tracking-[0.3em] font-medium" :class="step >= 1 ? 'text-aura-gold' : 'text-white/50'">Shipping</span>
                    </div>
                    <div class="w-4 lg:w-8 h-[1px] transition-colors duration-500" :class="step >= 2 ? 'bg-aura-gold/50' : 'bg-white/10'"></div>
                    <div class="flex items-center gap-2 transition-all duration-500" :class="step >= 2 ? 'opacity-100' : 'opacity-30'">
                        <div class="w-1.5 h-1.5 rounded-full transition-colors duration-500 shadow-[0_0_10px_currentColor]" :class="step >= 2 ? 'bg-aura-gold text-aura-gold' : 'bg-white/20 text-transparent'"></div>
                        <span class="text-[8px] uppercase tracking-[0.3em] font-medium" :class="step >= 2 ? 'text-aura-gold' : 'text-white/50'">Payment</span>
                    </div>
                    <div class="w-4 lg:w-8 h-[1px] transition-colors duration-500" :class="step === 3 ? 'bg-aura-gold/50' : 'bg-white/10'"></div>
                    <div class="flex items-center gap-2 transition-all duration-500" :class="step === 3 ? 'opacity-100' : 'opacity-30'">
                        <div class="w-1.5 h-1.5 rounded-full transition-colors duration-500 shadow-[0_0_10px_currentColor]" :class="step === 3 ? 'bg-aura-gold text-aura-gold' : 'bg-white/20 text-transparent'"></div>
                        <span class="text-[8px] uppercase tracking-[0.3em] font-medium" :class="step === 3 ? 'text-aura-gold' : 'text-white/50'">Review</span>
                    </div>
                </div>
            </div>
            <div class="text-[10px] text-aura-soft/50 uppercase tracking-[0.2em] font-light flex items-center gap-2 border border-white/5 bg-white/[0.02] px-4 py-2 rounded-sm backdrop-blur-sm reveal opacity-0" style="transition-delay: 0.2s">
                 <svg class="w-3 h-3 text-aura-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> 
                 SSL Encrypted
            </div>
        </header>

        <form x-ref="form" action="{{ route('checkout.process') }}" method="POST" @submit.prevent="submitOrder" class="grid lg:grid-cols-12 gap-16 lg:gap-24">
            @csrf
            
            <div class="lg:col-span-7 relative">
                
                {{-- Global Error Check from Backend --}}
                @if ($errors->any())
                <div class="mb-8 p-6 border border-red-500/30 bg-red-500/10 rounded-sm">
                    <p class="text-[10px] uppercase tracking-widest text-red-400 mb-4 font-bold">Please correct the following errors:</p>
                    <ul class="space-y-2 text-[10px] text-red-300 opacity-80 uppercase tracking-widest leading-relaxed">
                        @foreach ($errors->all() as $error)
                            <li class="flex items-start gap-2">
                                <span class="text-red-500 mt-0.5">•</span> {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Step 1: Shipping Details --}}
                <div x-show="step === 1" 
                     x-transition:enter="transition ease-out duration-700" 
                     x-transition:enter-start="opacity-0 translate-y-8" 
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-16">
                    
                    <section class="space-y-8">
                        <div class="flex items-end justify-between border-b border-white/10 pb-4">
                            <h2 class="text-[11px] uppercase tracking-[0.5em] text-aura-soft/80">Contact Information</h2>
                        </div>
                        <div class="grid grid-cols-2 gap-x-8 gap-y-10">
                            <div class="col-span-2 relative group">
                                <label class="text-[8px] uppercase tracking-widest transition-all duration-500 block mb-3 font-medium" :class="errors.email ? 'text-red-400' : 'text-aura-gold'">Email Address *</label>
                                <input x-model="form.email" @blur="validateField('email', 1)" @keyup="if(errors.email) validateField('email', 1)" type="email" name="email" class="w-full bg-aura-onyx/30 border py-5 px-5 text-sm focus:ring-1 focus:ring-aura-gold outline-none transition-all font-light rounded-sm shadow-inner" :class="errors.email ? 'border-red-500/50 focus:border-red-500 bg-red-500/5' : 'border-white/10 focus:border-aura-gold'">
                                <template x-if="errors.email"><span class="absolute -bottom-6 left-0 text-[9px] text-red-500 uppercase tracking-widest mt-1" x-text="'* ' + errors.email"></span></template>
                            </div>
                            <div class="col-span-2 md:col-span-1 relative group">
                                <label class="text-[8px] uppercase tracking-widest transition-all duration-500 block mb-3 font-medium" :class="errors.first_name ? 'text-red-400' : 'text-aura-gold'">First Name *</label>
                                <input x-model="form.first_name" @blur="validateField('first_name', 1)" @keyup="if(errors.first_name) validateField('first_name', 1)" type="text" name="first_name" class="w-full bg-aura-onyx/30 border py-5 px-5 text-sm focus:ring-1 focus:ring-aura-gold outline-none transition-all font-light rounded-sm shadow-inner" :class="errors.first_name ? 'border-red-500/50 focus:border-red-500 bg-red-500/5' : 'border-white/10 focus:border-aura-gold'">
                                <template x-if="errors.first_name"><span class="absolute -bottom-6 left-0 text-[9px] text-red-500 uppercase tracking-widest mt-1" x-text="'* ' + errors.first_name"></span></template>
                            </div>
                            <div class="col-span-2 md:col-span-1 relative group">
                                <label class="text-[8px] uppercase tracking-widest transition-all duration-500 block mb-3 font-medium" :class="errors.last_name ? 'text-red-400' : 'text-aura-gold'">Last Name *</label>
                                <input x-model="form.last_name" @blur="validateField('last_name', 1)" @keyup="if(errors.last_name) validateField('last_name', 1)" type="text" name="last_name" class="w-full bg-aura-onyx/30 border py-5 px-5 text-sm focus:ring-1 focus:ring-aura-gold outline-none transition-all font-light rounded-sm shadow-inner" :class="errors.last_name ? 'border-red-500/50 focus:border-red-500 bg-red-500/5' : 'border-white/10 focus:border-aura-gold'">
                                <template x-if="errors.last_name"><span class="absolute -bottom-6 left-0 text-[9px] text-red-500 uppercase tracking-widest mt-1" x-text="'* ' + errors.last_name"></span></template>
                            </div>
                        </div>
                    </section>

                    <section class="space-y-8">
                        <div class="flex items-end justify-between border-b border-white/10 pb-4">
                            <h2 class="text-[11px] uppercase tracking-[0.5em] text-aura-soft/80">Shipping Address</h2>
                        </div>
                        <div class="grid grid-cols-2 gap-x-8 gap-y-10">
                            <div class="col-span-2 relative group">
                                <label class="text-[8px] uppercase tracking-widest block mb-3 font-medium" :class="errors.address ? 'text-red-400' : 'text-aura-gold'">Street Address *</label>
                                <input x-model="form.address" @blur="validateField('address', 1)" @keyup="if(errors.address) validateField('address', 1)" type="text" name="address" class="w-full bg-aura-onyx/30 border py-5 px-5 text-sm focus:ring-1 focus:ring-aura-gold outline-none transition-all font-light rounded-sm shadow-inner" :class="errors.address ? 'border-red-500/50 focus:border-red-500 bg-red-500/5' : 'border-white/10 focus:border-aura-gold'">
                                <template x-if="errors.address"><span class="absolute -bottom-6 left-0 text-[9px] text-red-500 uppercase tracking-widest mt-1" x-text="'* ' + errors.address"></span></template>
                            </div>
                            <div class="col-span-2 md:col-span-1 relative group">
                                <label class="text-[8px] uppercase tracking-widest block mb-3 font-medium" :class="errors.city ? 'text-red-400' : 'text-aura-gold'">City *</label>
                                <input x-model="form.city" @blur="validateField('city', 1)" @keyup="if(errors.city) validateField('city', 1)" type="text" name="city" class="w-full bg-aura-onyx/30 border py-5 px-5 text-sm focus:ring-1 focus:ring-aura-gold outline-none transition-all font-light rounded-sm shadow-inner" :class="errors.city ? 'border-red-500/50 focus:border-red-500 bg-red-500/5' : 'border-white/10 focus:border-aura-gold'">
                                <template x-if="errors.city"><span class="absolute -bottom-6 left-0 text-[9px] text-red-500 uppercase tracking-widest mt-1" x-text="'* ' + errors.city"></span></template>
                            </div>
                            <div class="col-span-2 md:col-span-1 relative group">
                                <label class="text-[8px] uppercase tracking-widest block mb-3 font-medium" :class="errors.phone ? 'text-red-400' : 'text-aura-gold'">Phone Number *</label>
                                <input x-model="form.phone" @blur="validateField('phone', 1)" @keyup="if(errors.phone) validateField('phone', 1)" type="text" name="phone" placeholder="+1" class="w-full bg-aura-onyx/30 border py-5 px-5 text-sm focus:ring-1 focus:ring-aura-gold outline-none transition-all font-light rounded-sm shadow-inner" :class="errors.phone ? 'border-red-500/50 focus:border-red-500 bg-red-500/5' : 'border-white/10 focus:border-aura-gold'">
                                <template x-if="errors.phone"><span class="absolute -bottom-6 left-0 text-[9px] text-red-500 uppercase tracking-widest mt-1" x-text="'* ' + errors.phone"></span></template>
                            </div>
                        </div>
                    </section>

                    <button type="button" @click="nextStep()" class="mt-8 px-10 py-6 bg-aura-onyx/80 backdrop-blur border border-white/10 text-white text-[10px] uppercase tracking-[0.4em] font-medium hover:bg-white hover:text-aura-dark transition-all duration-700 active:scale-95 shadow-lg flex items-center gap-4 group w-full justify-center">
                        Continue to Payment
                        <svg class="w-4 h-4 text-aura-gold group-hover:text-aura-dark transition-colors group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>

                {{-- Step 2: Payment --}}
                <div x-show="step === 2" 
                     x-transition:enter="transition ease-out duration-700 delay-150" 
                     x-transition:enter-start="opacity-0 translate-x-8" 
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="space-y-12">
                     
                     <div class="flex items-center gap-4 text-[10px] uppercase tracking-[0.3em] font-bold text-aura-gold cursor-pointer hover:text-white transition-colors border border-white/10 bg-white/5 inline-flex px-4 py-2 rounded-sm backdrop-blur-sm" @click="step = 1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        Return to Shipping
                     </div>

                    <div class="space-y-6">
                        <h2 class="text-[11px] uppercase tracking-[0.5em] text-aura-soft/80 border-b border-white/10 pb-4">Select Payment Method</h2>
                        
                        {{-- Card Option --}}
                        <label class="relative flex flex-col p-6 lg:p-8 border rounded-sm cursor-pointer group transition-all duration-500 overflow-hidden"
                               :class="payment === 'card' ? 'border-aura-gold bg-aura-gold/5 shadow-[0_0_40px_rgba(212,175,55,0.08)]' : 'border-white/5 bg-aura-onyx/20 hover:border-aura-gold/30'">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-4">
                                    <input type="radio" name="payment" value="card" x-model="payment" @change="validateField('payment', 2)" class="w-4 h-4 accent-aura-gold">
                                    <span class="text-[11px] uppercase tracking-[0.3em] font-medium" :class="payment === 'card' ? 'text-aura-gold' : 'text-aura-soft'">Credit / Debit Card</span>
                                </div>
                                <div class="flex gap-3 opacity-50 filter drop-shadow hover:opacity-100 transition-opacity">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="h-4 filter invert opacity-80" alt="Visa">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-4 filter invert opacity-80" alt="Mastercard">
                                </div>
                            </div>
                            
                            {{-- Simulated Stripe Element --}}
                            <div class="mt-8 space-y-8" x-show="payment === 'card'" x-collapse>
                                <div class="p-8 bg-black/40 border border-white/5 rounded-sm space-y-8 shadow-inner">
                                    <div class="relative group">
                                        <label class="text-[8px] uppercase tracking-widest block mb-3 font-medium" :class="errors.card_number ? 'text-red-400' : 'text-aura-gold'">Card Number *</label>
                                        <div class="relative flex items-center border rounded-sm transition-all bg-aura-onyx/30" :class="errors.card_number ? 'border-red-500/50 focus-within:border-red-500 bg-red-500/5' : 'border-white/10 focus-within:border-aura-gold'">
                                            <div class="pl-4 opacity-50"><svg class="w-4 h-4 text-aura-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg></div>
                                            <input x-model="form.card_number" @input="formatCardNumber" @blur="validateField('card_number', 2)" @keyup="if(errors.card_number) validateField('card_number', 2)" type="text" name="card_number" placeholder="0000 0000 0000 0000" class="w-full bg-transparent py-5 px-4 text-sm font-mono tracking-widest outline-none placeholder:text-white/20">
                                        </div>
                                        <template x-if="errors.card_number"><span class="absolute -bottom-6 left-0 text-[8px] uppercase tracking-widest text-red-500 mt-1" x-text="'* ' + errors.card_number"></span></template>
                                    </div>
                                    <div class="grid grid-cols-2 gap-x-8 gap-y-10">
                                        <div class="relative group">
                                            <label class="text-[8px] uppercase tracking-widest block mb-3 font-medium" :class="errors.card_expiry ? 'text-red-400' : 'text-aura-gold'">Expiry Date *</label>
                                            <input x-model="form.card_expiry" @input="formatExpiry" @blur="validateField('card_expiry', 2)" @keyup="if(errors.card_expiry) validateField('card_expiry', 2)" type="text" name="card_expiry" placeholder="MM/YY" class="w-full bg-aura-onyx/30 border py-5 px-5 text-sm font-mono tracking-widest outline-none rounded-sm transition-all" :class="errors.card_expiry ? 'border-red-500/50 focus:border-red-500 bg-red-500/5' : 'border-white/10 focus:border-aura-gold'">
                                            <template x-if="errors.card_expiry"><span class="absolute -bottom-6 left-0 text-[8px] uppercase tracking-widest text-red-500 mt-1" x-text="'* ' + errors.card_expiry"></span></template>
                                        </div>
                                        <div class="relative group flex flex-col justify-end">
                                            <div class="flex items-center justify-between mb-3">
                                                 <label class="text-[8px] uppercase tracking-widest font-medium" :class="errors.card_cvc ? 'text-red-400' : 'text-aura-gold'">CVC / CVV *</label>
                                                 <svg class="w-3.5 h-3.5 text-white/20 hover:text-aura-gold transition-colors cursor-help" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                            <input x-model="form.card_cvc" @input="formatCVC" @blur="validateField('card_cvc', 2)" @keyup="if(errors.card_cvc) validateField('card_cvc', 2)" type="password" name="card_cvc" placeholder="•••" maxlength="4" class="w-full bg-aura-onyx/30 border py-5 px-5 text-sm font-mono tracking-widest outline-none rounded-sm transition-all" :class="errors.card_cvc ? 'border-red-500/50 focus:border-red-500 bg-red-500/5' : 'border-white/10 focus:border-aura-gold'">
                                            <template x-if="errors.card_cvc"><span class="absolute -bottom-6 left-0 text-[8px] uppercase tracking-widest text-red-500 mt-1" x-text="'* ' + errors.card_cvc"></span></template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        {{-- PayPal Option --}}
                        <label class="relative flex flex-col p-6 lg:p-8 border rounded-sm cursor-pointer transition-all duration-500 overflow-hidden"
                               :class="payment === 'paypal' ? 'border-aura-gold bg-aura-gold/5 shadow-[0_0_40px_rgba(212,175,55,0.08)]' : 'border-white/5 bg-aura-onyx/20 hover:border-aura-gold/30'">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <input type="radio" name="payment" value="paypal" x-model="payment" @change="validateField('payment', 2)" class="w-4 h-4 accent-aura-gold">
                                    <span class="text-[11px] uppercase tracking-[0.3em] font-medium" :class="payment === 'paypal' ? 'text-aura-gold' : 'text-aura-soft'">PayPal</span>
                                </div>
                                <div class="opacity-80 flex items-center bg-white px-3 py-1 rounded-sm shadow-sm hover:scale-105 transition-transform">
                                    <span class="font-bold tracking-tight italic text-[#00457C] text-sm">PayPal</span>
                                </div>
                            </div>
                            <div class="mt-6 text-[10px] uppercase tracking-widest opacity-50 leading-loose border-t border-white/5 pt-6" x-show="payment === 'paypal'" x-collapse>
                                You will be seamlessly redirected to PayPal to complete your purchase securely.
                            </div>
                        </label>

                        {{-- COD Option --}}
                        <label class="relative flex flex-col p-6 lg:p-8 border rounded-sm cursor-pointer transition-all duration-500 overflow-hidden"
                               :class="payment === 'cod' ? 'border-aura-gold bg-aura-gold/5 shadow-[0_0_40px_rgba(212,175,55,0.08)]' : 'border-white/5 bg-aura-onyx/20 hover:border-aura-gold/30'">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <input type="radio" name="payment" value="cod" x-model="payment" @change="validateField('payment', 2)" class="w-4 h-4 accent-aura-gold">
                                    <span class="text-[11px] uppercase tracking-[0.3em] font-medium" :class="payment === 'cod' ? 'text-aura-gold' : 'text-aura-soft'">Cash on Delivery</span>
                                </div>
                            </div>
                            <div class="mt-6 text-[10px] uppercase tracking-widest opacity-50 leading-loose border-t border-white/5 pt-6" x-show="payment === 'cod'" x-collapse>
                                Pay instantly via cash or terminal upon receiving your curated pieces. Handled by our premium delivery partners.
                            </div>
                        </label>
                    </div>

                    <button type="button" @click="nextStep()" class="mt-8 px-10 py-6 bg-aura-onyx/80 backdrop-blur border border-white/10 text-white text-[10px] uppercase tracking-[0.4em] font-medium hover:bg-white hover:text-aura-dark transition-all duration-700 active:scale-95 shadow-lg flex items-center gap-4 w-full justify-center group">
                        Review Order
                        <svg class="w-4 h-4 text-aura-gold group-hover:text-aura-dark transition-colors group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>

                {{-- Step 3: Review --}}
                <div x-show="step === 3" 
                     x-transition:enter="transition ease-out duration-700 delay-150" 
                     x-transition:enter-start="opacity-0 translate-x-8" 
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="space-y-12">
                     
                     <div class="flex items-center gap-4 text-[10px] uppercase tracking-[0.3em] font-bold text-aura-gold cursor-pointer hover:text-white transition-colors border border-white/10 bg-white/5 inline-flex px-4 py-2 rounded-sm backdrop-blur-sm" @click="step = 2">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        Return to Payment
                     </div>

                     <div class="p-10 border border-white/10 bg-aura-onyx/30 backdrop-blur-sm rounded-sm space-y-10 shadow-inner relative overflow-hidden">
                         <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent pointer-events-none"></div>
                         
                         <div class="relative z-10">
                             <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                                 <h4 class="text-[10px] uppercase tracking-[0.4em] font-bold text-aura-gold">Shipping Summary</h4>
                                 <button type="button" @click="step = 1" class="text-[9px] uppercase tracking-widest opacity-40 hover:opacity-100 transition-opacity flex items-center gap-2">Edit <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
                             </div>
                             <p class="text-[13px] font-display italic tracking-wide text-aura-soft mb-2" x-text="form.first_name + ' ' + form.last_name"></p>
                             <p class="text-[11px] font-light tracking-widest opacity-60 mb-1" x-text="form.email"></p>
                             <p class="text-[11px] font-light tracking-widest opacity-60" x-text="form.phone"></p>
                             <div class="mt-6 flex items-start gap-3 bg-black/20 p-4 rounded-sm border border-white/5">
                                 <svg class="w-4 h-4 text-aura-gold mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                 <p class="text-[10px] uppercase tracking-[0.2em] opacity-80 leading-relaxed" x-text="form.address + ', ' + form.city"></p>
                             </div>
                         </div>
                         
                         <div class="pt-2 relative z-10">
                            <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                                <h4 class="text-[10px] uppercase tracking-[0.4em] font-bold text-aura-gold">Payment Method</h4>
                                <button type="button" @click="step = 2" class="text-[9px] uppercase tracking-widest opacity-40 hover:opacity-100 transition-opacity flex items-center gap-2">Edit <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
                            </div>
                            
                            <div x-show="payment === 'card'" class="flex items-center gap-4">
                                <div class="w-12 h-8 bg-white rounded-sm flex items-center justify-center p-2 shadow-inner"><img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-full object-contain"></div>
                                <div>
                                    <p class="text-[11px] font-mono tracking-widest opacity-80">•••• •••• •••• <span x-text="form.card_number.slice(-4)"></span></p>
                                    <p class="text-[9px] uppercase tracking-widest opacity-40 mt-1">Exp: <span x-text="form.card_expiry"></span></p>
                                </div>
                            </div>
                            
                            <div x-show="payment === 'paypal'" class="flex items-center gap-4">
                                <div class="w-12 h-8 bg-white rounded-sm flex items-center justify-center shadow-inner"><span class="font-bold italic text-[#00457C] text-[10px]">PayPal</span></div>
                                <p class="text-[11px] uppercase tracking-[0.2em] opacity-80">PayPal Express Checkout</p>
                            </div>
                            
                            <div x-show="payment === 'cod'" class="flex items-center gap-4">
                                <div class="w-12 h-8 bg-aura-onyx border border-aura-gold/30 rounded-sm flex items-center justify-center shadow-inner"><svg class="w-4 h-4 text-aura-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
                                <p class="text-[11px] uppercase tracking-[0.2em] opacity-80">Cash on Delivery</p>
                            </div>
                         </div>
                     </div>
                </div>

            </div>

            {{-- Summary Sidebar --}}
            <div class="lg:col-span-5 reveal opacity-0 translate-y-10 relative z-20" style="transition-delay: 0.3s">
                <div class="sticky top-32 bg-aura-onyx/40 p-8 lg:p-10 border border-white/5 backdrop-blur-2xl shadow-[0_30px_100px_rgba(0,0,0,0.8)] rounded-sm">
                    <h3 class="text-[11px] uppercase tracking-[0.4em] mb-10 text-aura-soft/80 border-b border-white/10 pb-6 flex items-center justify-between">
                        Order Summary
                        <span class="text-[9px] text-aura-gold/50 bg-aura-gold/5 px-3 py-1 rounded-sm">{{ count($cart) }} Items</span>
                    </h3>
                    
                    <div class="space-y-6 mb-10 max-h-[350px] overflow-y-auto pr-4 custom-scrollbar">
                        @foreach($cart as $id => $details)
                        <div class="flex gap-6 items-center group">
                            <div class="w-16 h-20 bg-aura-onyx flex-shrink-0 rounded-sm overflow-hidden relative shadow-md">
                                <img src="{{ asset('images/'.$details['image']) }}" class="w-full h-full object-cover grayscale opacity-80 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-700">
                                <div class="absolute inset-0 bg-aura-dark/20 group-hover:bg-transparent transition-colors"></div>
                            </div>
                            <div class="flex-1 flex flex-col justify-center">
                                <h4 class="text-[10px] uppercase tracking-[0.2em] text-aura-soft mb-1 group-hover:text-aura-gold transition-colors">{{ $details['name'] }}</h4>
                                <p class="text-[8px] text-aura-soft/40 font-light tracking-widest uppercase">Qty: {{ $details['quantity'] }}</p>
                            </div>
                            <div class="text-[11px] tracking-widest font-medium opacity-80 group-hover:text-white transition-colors text-right">${{ number_format($details['price'] * $details['quantity'], 2) }}</div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-white/10 pt-8 space-y-5 bg-black/10 -mx-8 lg:-mx-10 px-8 lg:px-10 pb-8 mt-4">
                        <div class="flex justify-between text-[9px] uppercase tracking-[0.3em] opacity-40">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-[9px] uppercase tracking-[0.3em] opacity-40">
                            <span>Taxes & Duties</span>
                            <span>Included</span>
                        </div>
                        <div class="flex justify-between text-[9px] uppercase tracking-[0.3em] text-aura-gold/80">
                            <span>Priority Delivery</span>
                            <span>Complimentary</span>
                        </div>
                        <div class="flex justify-between items-end pt-6 mt-4 border-t border-white/10">
                            <span class="text-[11px] uppercase tracking-[0.4em] font-bold text-aura-soft">Total</span>
                            <span class="text-3xl lg:text-4xl font-display italic text-aura-gold drop-shadow-[0_0_15px_rgba(212,175,55,0.3)]">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <div x-show="step === 3" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="overflow: hidden;">
                        <x-luxury-button type="submit" class="w-full mt-8 py-6 group shadow-[0_10px_40px_rgba(212,175,55,0.15)] flex justify-center hover:shadow-[0_15px_60px_rgba(212,175,55,0.3)]">
                            <span class="relative z-10 flex items-center gap-3 text-[10px] tracking-[0.4em]">
                                <svg class="w-4 h-4 text-aura-dark/70  group-hover:text-aura-dark transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Place Secure Order
                            </span>
                            <div class="absolute inset-0 bg-aura-gold translate-y-full group-hover:translate-y-0 transition-transform duration-700 ease-[cubic-bezier(0.19,1,0.22,1)]"></div>
                        </x-luxury-button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutWizard', () => ({
            step: 1,
            isProcessing: false,
            payment: 'card',
            form: {
                email: '{{ old("email") }}',
                first_name: '{{ old("first_name") }}',
                last_name: '{{ old("last_name") }}',
                address: '{{ old("address") }}',
                city: '{{ old("city") }}',
                phone: '{{ old("phone") }}',
                card_number: '{{ old("card_number") }}',
                card_expiry: '{{ old("card_expiry") }}',
                card_cvc: '{{ old("card_cvc") }}'
            },
            errors: {},
            
            init() {
                // If there are laravel validation errors naturally passed, fallback to step 1
                @if($errors->any())
                    this.step = 1;
                @endif
                setTimeout(() => {
                    gsap.to(".reveal", { opacity: 1, y: 0, x: 0, duration: 1.5, ease: "expo.out", stagger: 0.2 });
                }, 100);
            },

            validateField(field, currentStep) {
                // Clear existing error for the field
                if(this.errors[field]) delete this.errors[field];
                
                if (currentStep === 1) {
                    if (field === 'email') {
                        if (!this.form.email) this.errors.email = 'Required';
                        else if (!/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/.test(this.form.email)) this.errors.email = 'Invalid format';
                    }
                    if (field === 'first_name' && !this.form.first_name) { this.errors.first_name = 'Required'; }
                    if (field === 'last_name' && !this.form.last_name) { this.errors.last_name = 'Required'; }
                    if (field === 'address' && !this.form.address) { this.errors.address = 'Required'; }
                    if (field === 'city' && !this.form.city) { this.errors.city = 'Required'; }
                    if (field === 'phone' && !this.form.phone) { this.errors.phone = 'Required'; }
                }
                
                if (currentStep === 2 && this.payment === 'card') {
                    if (field === 'card_number') {
                        let cn = this.form.card_number.replace(/\s/g, '');
                        if (!cn || cn.length < 15) this.errors.card_number = 'Valid number required';
                    }
                    if (field === 'card_expiry') {
                        if (!this.form.card_expiry || !/^(0[1-9]|1[0-2])\/?([0-9]{2})$/.test(this.form.card_expiry)) this.errors.card_expiry = 'Use MM/YY';
                    }
                    if (field === 'card_cvc') {
                        if (!this.form.card_cvc || this.form.card_cvc.length < 3) this.errors.card_cvc = 'Required';
                    }
                }
            },

            validateStep(currentStep) {
                let isValid = true;
                if (currentStep === 1) {
                    ['email', 'first_name', 'last_name', 'address', 'city', 'phone'].forEach(f => this.validateField(f, 1));
                    if(Object.keys(this.errors).some(k => ['email', 'first_name', 'last_name', 'address', 'city', 'phone'].includes(k))) isValid = false;
                }
                
                if (currentStep === 2 && this.payment === 'card') {
                    ['card_number', 'card_expiry', 'card_cvc'].forEach(f => this.validateField(f, 2));
                    if(Object.keys(this.errors).some(k => ['card_number', 'card_expiry', 'card_cvc'].includes(k))) isValid = false;
                }
                
                return isValid;
            },
            
            nextStep() {
                if (this.validateStep(this.step)) {
                    this.step++;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    // Shake effect or slight visual cue would go here ideally
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            },
            
            formatCardNumber(e) {
                let v = e.target.value.replace(/\D/g, '').substring(0, 16);
                let parts = v.match(/.{1,4}/g);
                this.form.card_number = parts ? parts.join(' ') : v;
                this.validateField('card_number', 2);
            },
            
            formatExpiry(e) {
                let v = e.target.value.replace(/\D/g, '').substring(0, 4);
                if (v.length >= 2 && e.inputType !== 'deleteContentBackward') {
                    v = v.substring(0,2) + '/' + v.substring(2);
                }
                this.form.card_expiry = v;
                if(v.length >= 5) this.validateField('card_expiry', 2);
            },
            
            formatCVC(e) {
                this.form.card_cvc = e.target.value.replace(/\D/g, '').substring(0, 4);
                if(this.form.card_cvc.length >= 3) this.validateField('card_cvc', 2);
            },
            
            submitOrder() {
                // Ensure everything is completely valid
                if (!this.validateStep(1)) { this.step = 1; window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
                if (!this.validateStep(2)) { this.step = 2; window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
                
                this.isProcessing = true;
                setTimeout(() => {
                    this.$refs.form.submit();
                }, 2000);
            }
        }));
    });
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 3px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(197, 160, 89, 0.2); border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(197, 160, 89, 0.4); }
</style>
@endsection