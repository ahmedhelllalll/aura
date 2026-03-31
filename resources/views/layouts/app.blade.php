<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AURA — Boutique</title>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400;0,6..96,700;1,6..96,400&family=Montserrat:wght@100;300;400;500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --gold: #C5A059;
            --dark: #0F0F0F;
            --soft: #FBFBFB;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: radial-gradient(circle at 50% -20%, #1a1a1a 0%, #0F0F0F 100%);
            color: var(--soft);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .nav-link {
            font-size: 10px;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            font-weight: 300;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.6s cubic-bezier(0.19, 1, 0.22, 1);
        }

        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        
        .nav-link.active {
            color: var(--gold);
        }

        .nav-link.active {
            color: var(--gold);
        }

        #cart-drawer {
            transform: translateX(100%);
            transition: transform 0.8s cubic-bezier(0.19, 1, 0.22, 1);
        }

        #cart-drawer.open { transform: translateX(0); }

        .cart-overlay {
            opacity: 0;
            visibility: hidden;
            transition: all 0.6s ease;
        }

        .cart-overlay.open {
            opacity: 1;
            visibility: visible;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
        }

        .glow-active {
            text-shadow: 0 0 20px var(--gold);
            color: var(--gold) !important;
            scale: 1.1;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        #aura-toast {
            transform: translateY(150%);
            opacity: 0;
            transition: all 0.8s cubic-bezier(0.19, 1, 0.22, 1);
            border: 1px solid rgba(197, 160, 89, 0.2);
        }

        #aura-toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="antialiased selection:bg-aura-gold selection:text-aura-dark overflow-x-hidden">
    <div class="noise"></div>
    <div id="loader" class="fixed inset-0 z-[200] bg-aura-dark flex items-center justify-center transition-opacity duration-1000">
        <div class="flex flex-col items-center gap-6">
            <div class="relative w-20 h-20">
                <div class="absolute inset-0 border-2 border-aura-gold/20 rounded-full"></div>
                <div class="absolute inset-0 border-t-2 border-aura-gold rounded-full animate-spin"></div>
            </div>
            <span class="font-display text-lg tracking-[0.8em] uppercase text-aura-gold animate-pulse">Aura</span>
        </div>
    </div>

    <div id="aura-toast" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[300] bg-aura-dark text-white px-8 py-5 flex items-center gap-6 shadow-[0_20px_50px_rgba(0,0,0,0.5)] backdrop-blur-xl">
        <span class="text-[9px] uppercase tracking-[0.5em] font-bold text-aura-gold">Added</span>
        <div class="w-[1px] h-4 bg-white/10"></div>
        <span id="toast-item-name" class="font-display italic text-sm tracking-wide">Product</span>
    </div>

    <div class="cart-overlay fixed inset-0 z-[110]" onclick="toggleCart()"></div>
    <div id="cart-drawer" class="fixed top-0 right-0 h-full w-full md:w-[450px] bg-aura-dark z-[120] border-l border-aura-gold/10 p-6 lg:p-10 flex flex-col shadow-2xl overflow-x-hidden">
        <div class="flex justify-between items-center mb-12">
            <h2 class="font-display text-3xl italic text-aura-soft">Your Bag</h2>
            <button onclick="toggleCart()" class="text-[10px] uppercase tracking-[0.3em] opacity-40 hover:opacity-100 transition-opacity italic">Close —</button>
        </div>
        <div id="cart-content" class="flex-1 overflow-y-auto overflow-x-hidden space-y-8 custom-scrollbar">
            @include('partials.cart-items')
        </div>
        <div class="pt-8 border-t border-aura-gold/10 space-y-6">
            <div class="flex justify-between items-end">
                <span class="text-[10px] uppercase tracking-[0.4em] opacity-40">Subtotal</span>
                <span id="cart-total" class="text-2xl font-display italic text-aura-soft">${{ number_format(collect(session('cart'))->sum(fn($item) => $item['price'] * $item['quantity']), 2) }}</span>
            </div>
            <a href="{{ route('checkout') }}" id="checkout-btn" class="block w-full text-center bg-aura-gold text-white py-5 text-[10px] uppercase tracking-[0.5em] font-bold hover:bg-white hover:text-aura-dark transition-all duration-700 shadow-lg">Checkout Now</a>
        </div>
    </div>

    <header id="lux-header" 
        x-data="{ scrolled: false, mobileMenu: false }" 
        @scroll.window="scrolled = (window.pageYOffset > 50)"
        class="fixed top-0 left-0 w-full h-20 lg:h-24 z-[100] transition-all duration-500 ease-in-out flex items-center px-6 lg:px-20"
        :class="scrolled ? 'bg-aura-dark/80 backdrop-blur-xl shadow-2xl border-b border-white/5' : 'bg-transparent border-b border-transparent'">
        
        <div class="w-full flex justify-between items-center relative z-10">
            <!-- Mobile Menu Toggle -->
            <button @click="mobileMenu = true" class="lg:hidden p-2 -ml-2 text-aura-soft hover:text-aura-gold transition-colors">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <line x1="4" y1="8" x2="20" y2="8"></line>
                    <line x1="4" y1="16" x2="20" y2="16"></line>
                </svg>
            </button>

            <!-- Desktop Nav -->
            <div class="hidden lg:flex space-x-12 items-center">
                <a href="{{ url('/#shop-section') }}" class="nav-link">Boutique</a>
                <a href="{{ url('/#about-section') }}" class="nav-link">Atelier</a>
            </div>

            <!-- Logo -->
            <a href="/" class="font-display tracking-[0.5em] uppercase absolute left-1/2 -translate-x-1/2 text-aura-soft text-xl lg:text-3xl hover:text-aura-gold transition-colors">Aura</a>

            <!-- Cart Section -->
            <div class="flex items-center space-x-4 lg:space-x-8">
                <button onclick="toggleCart()" id="bag-btn" class="group relative p-2 text-aura-soft hover:text-aura-gold transition-all duration-500">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span id="cart-count-badge" class="absolute -top-1 -right-1 bg-aura-gold text-white text-[8px] font-bold w-4 h-4 rounded-full flex items-center justify-center transition-all duration-500 {{ session('cart') && count(session('cart')) > 0 ? 'scale-100 opacity-100' : 'scale-0 opacity-0' }}">
                        <span id="cart-count">{{ session('cart') ? count(session('cart')) : 0 }}</span>
                    </span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <template x-teleport="body">
            <div x-show="mobileMenu" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-500"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-[150] bg-aura-dark/95 backdrop-blur-xl flex flex-col items-center justify-center p-10 lg:hidden"
                 x-cloak>
                <button @click="mobileMenu = false" class="absolute top-10 right-10 text-[10px] uppercase tracking-[0.3em] opacity-40 hover:opacity-100 transition-opacity italic">Close —</button>
                <nav class="flex flex-col items-center space-y-12 text-center">
                    <a href="/" @click="mobileMenu = false" class="font-display text-4xl tracking-[0.5em] uppercase text-aura-soft mb-8">Aura</a>
                    <a href="{{ url('/#shop-section') }}" @click="mobileMenu = false" class="text-xs uppercase tracking-[0.5em] hover:text-aura-gold transition-colors">Boutique</a>
                    <a href="{{ url('/#about-section') }}" @click="mobileMenu = false" class="text-xs uppercase tracking-[0.5em] hover:text-aura-gold transition-colors">Atelier</a>
                    <a href="#" @click="mobileMenu = false" class="text-xs uppercase tracking-[0.5em] hover:text-aura-gold transition-colors">Experience</a>
                    <div class="pt-12 flex gap-8 opacity-40">
                        <a href="#" class="hover:text-aura-gold transition-colors">
                            <span class="text-[8px] uppercase tracking-widest">Instagram</span>
                        </a>
                        <a href="#" class="hover:text-aura-gold transition-colors">
                            <span class="text-[8px] uppercase tracking-widest">Twitter</span>
                        </a>
                    </div>
                </nav>
            </div>
        </template>
    </header>

    <main class="relative z-10 flex-grow">
        <div class="fixed top-28 right-8 z-[200] max-w-sm w-full space-y-4">
            @if(session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif
            @if(session('error'))
                <x-alert type="error" :message="session('error')" />
            @endif
            @if($errors->any())
                @foreach($errors->all() as $error)
                    <x-alert type="error" :message="$error" />
                @endforeach
            @endif
        </div>
        @yield('content')
    </main>

    @unless(request()->routeIs('products.show'))
    <footer class="py-16 border-t border-white/5 relative z-10 mt-auto bg-black/20">
        <div class="flex flex-col items-center justify-center gap-8">
            <h2 class="font-display text-3xl tracking-widest text-aura-soft opacity-30">Aura</h2>
            <div class="flex gap-8 text-[9px] uppercase tracking-[0.4em] opacity-40">
                <a href="#" class="hover:text-aura-gold transition-colors">Instagram</a>
                <a href="#" class="hover:text-aura-gold transition-colors">Twitter</a>
                <a href="#contact-section" class="hover:text-aura-gold transition-colors">Contact</a>
            </div>
            <div class="w-12 h-[1px] bg-aura-gold/20 my-2"></div>
            <p class="text-[8px] uppercase tracking-[0.4em] text-aura-gold/40">
                © {{ date('Y') }} Aura. Developed By Helel.
            </p>
        </div>
    </footer>
    @endunless

    <script>

        function toggleCart() {
            document.getElementById('cart-drawer').classList.toggle('open');
            document.querySelector('.cart-overlay').classList.toggle('open');
        }

        function showToast(name) {
            const toast = document.getElementById('aura-toast');
            document.getElementById('toast-item-name').innerText = name;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3500);
        }

        function updateCartBadge(count) {
            const badge = document.getElementById('cart-count-badge');
            const countEl = document.getElementById('cart-count');
            if (badge && countEl) {
                countEl.innerText = count;
                if (count > 0) {
                    badge.classList.remove('scale-0', 'opacity-0');
                    badge.classList.add('scale-100', 'opacity-100');
                } else {
                    badge.classList.add('scale-0', 'opacity-0');
                    badge.classList.remove('scale-100', 'opacity-100');
                }
            }
        }

        let activeSubmitter = null;
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('button[type="submit"]');
            if (btn) activeSubmitter = btn;
        }, true);

        document.addEventListener('submit', async (e) => {
            if (e.target.classList.contains('ajax-cart-form') || e.target.classList.contains('ajax-cart-update-form') || e.target.classList.contains('ajax-cart-remove-form')) {
                e.preventDefault();
                const form = e.target;
                
                if (form.dataset.submitting === 'true') return;
                form.dataset.submitting = 'true';

                const formData = new FormData(form);
                
                // Loader excised from AJAX per luxury speed requirements
                // const loader = document.getElementById('loader');
                // if (loader) { ... }

                const submitter = e.submitter || activeSubmitter;
                if (submitter && submitter.name) {
                    formData.append(submitter.name, submitter.value);
                }

                const bagBtn = document.getElementById('bag-btn');
                const isSilent = form.dataset.silent === 'true';

                // Visual buffer for quick updates
                if (form.classList.contains('ajax-cart-update-form')) {
                    form.style.opacity = '0.5';
                    form.style.pointerEvents = 'none';
                }

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                    });
                    
                    if (!response.ok) throw new Error('Network Error or Validation Failure');
                    const data = await response.json();

                    if (data.success && typeof data.quantity !== 'undefined' && data.quantity !== null) {
                        // Granular quantity update
                        const targetId = data.product_id || formData.get('id');
                        const itemCard = document.getElementById('cart-item-' + targetId);
                        if (itemCard) {
                            const qtyEl = itemCard.querySelector('.item-quantity');
                            const totalEl = itemCard.querySelector('.item-total');
                            
                            if (qtyEl) qtyEl.innerText = data.quantity;
                            if (totalEl && data.item_total != null) totalEl.innerText = '$' + data.item_total;
                            
                            const decreaseBtn = itemCard.querySelector('.decrease-btn');
                            if (decreaseBtn) {
                                if (data.quantity <= 1) decreaseBtn.setAttribute('disabled', 'disabled');
                                else decreaseBtn.removeAttribute('disabled');
                            }
                        }
                        const cartTotalEl = document.getElementById('cart-total');
                        if (cartTotalEl && data.cart_total != null) cartTotalEl.innerText = '$' + data.cart_total;
                        
                        if (data.count !== undefined) {
                            updateCartBadge(data.count);
                        }
                        
                        if (!isSilent) showToast('Quantity Updated');

                    } else if (data.success && typeof data.removed_id !== 'undefined' && data.removed_id !== null) {
                        // Smooth removal animation
                        const row = document.getElementById('cart-item-' + data.removed_id);
                        if(row) {
                            row.style.transition = 'all 0.5s cubic-bezier(0.19,1,0.22,1)';
                            row.style.opacity = '0';
                            row.style.transform = 'translateY(-10px)';
                            setTimeout(() => {
                                document.getElementById('cart-content').innerHTML = data.html || '';
                                const ct = document.getElementById('cart-total');
                                if (ct && data.total != null) ct.innerText = '$' + data.total;
                                const cc = document.getElementById('cart-count');
                                if (cc && data.count != null) updateCartBadge(data.count);
                                
                                showToast('Item Removed');
                            }, 500);
                        }
                    } else if (data.html) {
                        // Standard addition
                        document.getElementById('cart-content').innerHTML = data.html;
                        if(data.count != null) updateCartBadge(data.count);
                        const ct = document.getElementById('cart-total');
                        if(ct && data.total != null) ct.innerText = '$' + data.total;
                        
                        if(bagBtn) {
                            bagBtn.classList.add('glow-active');
                            setTimeout(() => bagBtn.classList.remove('glow-active'), 1200);
                        }

                        if (form.dataset.productName) {
                            showToast(form.dataset.productName);
                        } else {
                            showToast('Added to Cart');
                        }
                        
                        // toggleCart() removed per silent UX requirement
                    }
                } catch (error) { 
                    console.error('Handled Cart Fetch Error:', error);
                    showToast('Action Failed');
                } finally {
                    form.dataset.submitting = 'false';
                    // Loader excised from AJAX per luxury speed requirements
                    /* if (loader) {
                        loader.style.opacity = '0';
                        setTimeout(() => loader.style.display = 'none', 1000);
                    } */
                    if (form.classList.contains('ajax-cart-update-form')) {
                        form.style.opacity = '1';
                        form.style.pointerEvents = 'auto';
                    }
                }
            }
        });

        window.addEventListener('load', () => {
            gsap.to("#loader", {
                opacity: 0, duration: 1.5, ease: "power4.inOut", onComplete: () => {
                    const ldr = document.getElementById("loader");
                    if(ldr) ldr.style.display = "none";
                    if (window.initAura) initAura();
                }
            });
        });

        // Empty Cart Checkout Guard
        document.getElementById('checkout-btn')?.addEventListener('click', function(e) {
            const countEl = document.getElementById('cart-count');
            const count = parseInt(countEl?.innerText || '0');
            
            if (count === 0) {
                e.preventDefault();
                showToast('You must add products before checkout');
            }
        });

        // Active Section Tracker
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');

        if(sections.length > 0 && navLinks.length > 0) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if(entry.isIntersecting) {
                        navLinks.forEach(link => {
                            link.classList.remove('active');
                            if(link.getAttribute('href') === '#' + entry.target.id) {
                                link.classList.add('active');
                            }
                        });
                    }
                });
            }, { rootMargin: '-50% 0px -50% 0px' });
            
            sections.forEach(sec => observer.observe(sec));
        }
    </script>
</body>
</html>