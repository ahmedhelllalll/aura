<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AURA — Admin Operations</title>
    <!-- Luxury Font Stack -->
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400;0,6..96,700;1,6..96,400&family=Montserrat:wght@100;300;400;500&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Core External Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --gold: #C5A059;
            --dark: #0F0F0F;
            --soft: #FBFBFB;
        }

        body {
            background-color: var(--dark);
            color: var(--soft);
            display: flex;
            min-height: 100vh;
        }

        .noise {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.05;
            pointer-events: none;
            z-index: 0;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 3px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(197, 160, 89, 0.2); border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(197, 160, 89, 0.4); }

        [x-cloak] { display: none !important; }
        
        .admin-nav-link {
            position: relative;
            transition: color 0.4s ease;
        }
        
        .admin-nav-link:hover {
            color: var(--gold);
        }

        .admin-nav-link.active {
            color: var(--gold);
        }

        .admin-nav-link.active::before {
            content: '';
            position: absolute;
            left: -1.5rem;
            top: 50%;
            transform: translateY(-50%);
            width: 2px;
            height: 1.5rem;
            background-color: var(--gold);
        }
    </style>
</head>

<body class="antialiased selection:bg-aura-gold selection:text-aura-dark flex overflow-hidden">
    <div class="noise"></div>
    
    {{-- Global Alert Slot Layer (Ensures strict deduplication) --}}
    <div class="fixed top-10 right-10 z-[300] max-w-sm w-full space-y-4">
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

    @if(session()->has('admin_logged_in') || request()->hasCookie('aura_admin_session'))
        {{-- Luxury Left Sidebar --}}
        <aside class="w-64 h-screen border-r border-white/5 bg-aura-onyx/30 backdrop-blur-md flex flex-col justify-between p-10 z-20 shrink-0">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="block mb-24 cursor-pointer hover:opacity-80 transition-opacity">
                    <h1 class="font-display text-2xl uppercase tracking-[0.5em] text-aura-soft">Aura</h1>
                    <span class="text-[8px] uppercase tracking-[0.4em] text-aura-gold opacity-60">Admin Operations</span>
                </a>

                <nav class="space-y-8 flex flex-col items-start w-full">
                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-link text-[10px] uppercase tracking-[0.3em] {{ request()->routeIs('admin.dashboard') ? 'active' : 'opacity-60' }}">Overview</a>
                    <a href="{{ route('admin.orders') ?? '#' }}" class="admin-nav-link text-[10px] uppercase tracking-[0.3em] {{ request()->routeIs('admin.orders*') ? 'active' : 'opacity-60' }}">Orders</a>
                    <a href="{{ route('admin.products') ?? '#' }}" class="admin-nav-link text-[10px] uppercase tracking-[0.3em] {{ request()->routeIs('admin.products*') ? 'active' : 'opacity-60' }}">Products</a>
                    <a href="{{ route('admin.categories') }}" class="admin-nav-link text-[10px] uppercase tracking-[0.3em] {{ request()->routeIs('admin.categories*') ? 'active' : 'opacity-60' }}">Collections</a>
                </nav>
            </div>

            <div class="space-y-6">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 text-[9px] uppercase tracking-[0.3em] opacity-40 hover:opacity-100 hover:text-aura-gold transition-colors">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                    View Storefront
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 text-[9px] uppercase tracking-[0.3em] opacity-50 hover:text-red-400 hover:opacity-100 transition-colors w-full text-left">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        Secure Logout
                    </button>
                </form>
            </div>
        </aside>
    @endif

    {{-- Main Content Window --}}
    <main class="flex-1 h-screen overflow-y-auto custom-scrollbar relative z-10">
        @yield('content')
    </main>

    <script>
        window.addEventListener('load', () => {
            gsap.to(".reveal", { opacity: 1, y: 0, x: 0, duration: 1.2, ease: "expo.out", stagger: 0.1 });
        });
    </script>
</body>
</html>
