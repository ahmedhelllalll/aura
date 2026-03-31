@extends('layouts.admin')

@section('content')
<section class="min-h-screen flex flex-col items-center justify-center px-8 relative overflow-hidden w-full">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(212,175,55,0.08),transparent_60%)]"></div>

    <div class="max-w-md w-full relative z-10 reveal opacity-0 text-center">
        <div class="mb-12">
            <h1 class="font-display text-4xl italic text-aura-soft mb-4">Aura Portal</h1>
            <p class="text-[9px] uppercase tracking-[0.5em] text-white/20">Authorized Personnel Only</p>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-8 bg-white/[0.02] backdrop-blur-md border border-white/5 p-10 shadow-2xl text-left">
            @csrf
            <div class="group">
                <label class="text-[8px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50">Identity</label>
                <input type="email" name="email" placeholder="admin@aura.com" class="w-full bg-transparent border-b border-white/10 py-3 text-sm focus:border-aura-gold outline-none transition-all font-light placeholder:text-white/5 text-white" required>
            </div>

            <div class="group">
                <label class="text-[8px] uppercase tracking-[0.4em] text-aura-gold mb-2 block opacity-50">Access Key</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full bg-transparent border-b border-white/10 py-3 text-sm focus:border-aura-gold outline-none transition-all font-light placeholder:text-white/5 text-white" required>
            </div>
            
            <label class="flex items-center gap-3 cursor-pointer group/check w-max">
                 <input type="checkbox" name="remember" value="1" class="hidden peer">
                 <div class="w-4 h-4 border border-white/20 peer-checked:bg-aura-gold peer-checked:border-aura-gold flex items-center justify-center transition-all bg-aura-onyx">
                      <svg class="w-3 h-3 text-aura-dark opacity-0 peer-checked:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                 </div>
                 <span class="text-[9px] uppercase tracking-[0.4em] text-white/40 group-hover/check:text-white transition-colors">Persist Session</span>
            </label>

            <button type="submit" class="w-full bg-aura-soft text-aura-dark py-5 text-[10px] uppercase tracking-[0.6em] font-bold hover:bg-aura-gold hover:text-white transition-all duration-700 shadow-[0_10px_30px_rgba(255,255,255,0.05)]">
                Authenticate
            </button>
        </form>
    </div>
</section>

<script>
    window.initAura = () => {
        gsap.to(".reveal", { opacity: 1, y: 0, duration: 2, ease: "expo.out" });
    };
</script>
@endsection