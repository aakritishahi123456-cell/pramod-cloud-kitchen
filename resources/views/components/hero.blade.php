
<section class="relative bg-white rounded-[24px] md:rounded-[40px] overflow-hidden shadow-2xl border border-slate-100 min-h-[500px] flex items-center justify-center text-center p-8 md:p-20 hero-mesh">
    {{-- Floating Elements --}}
    <div class="hidden lg:block absolute top-12 left-12 w-40 h-40 animate-float pointer-events-none opacity-90">
       <img src="https://images.unsplash.com/photo-1625220194771-7ebdea0b70b9?w=300&q=80" class="rounded-full shadow-2xl border-4 border-white rotate-[-15deg]" alt="Floating Momo">
    </div>
    <div class="hidden lg:block absolute top-20 right-16 w-44 h-44 animate-float-fast pointer-events-none opacity-90">
       <img src="https://images.unsplash.com/photo-1563379091339-03b17af4a4f9?w=300&q=80" class="rounded-full shadow-2xl border-4 border-white rotate-[15deg]" alt="Floating Biryani">
    </div>

    {{-- Content --}}
    <div class="relative z-10 max-w-4xl space-y-8 animate-in slide-in-from-bottom-6 duration-1000">
        <div class="inline-flex items-center gap-2 bg-[#BCD9A2]/15 px-5 py-2 rounded-full border border-[#BCD9A2]/30 backdrop-blur-sm">
           <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
           <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-700">Kitchen is now accepting orders</span>
        </div>

        <h1 class="text-5xl md:text-8xl font-black text-slate-800 tracking-tighter leading-[0.95]">
            Better food for <br>
            <span class="text-[#FF9760] italic">more people.</span>
        </h1>

        <p class="text-slate-500 text-lg md:text-xl font-medium max-w-xl mx-auto leading-relaxed">
            Fresh, authentic, and hyperlocal flavors from the heart of Birendranagar delivered to your table in under 35 minutes.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
            <a href="{{ route('home') }}" class="bg-slate-800 text-white px-10 py-5 rounded-full font-black text-xs uppercase tracking-[0.2em] shadow-2xl shadow-slate-800/20 hover:scale-105 active:scale-95 transition-all group flex items-center gap-3">
                Order Online
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </a>
            
            <div class="flex items-center gap-3 px-6 py-2">
                <div class="flex -space-x-3">
                    <img class="w-8 h-8 rounded-full border-2 border-white bg-slate-200" src="https://i.pravatar.cc/100?img=11">
                    <img class="w-8 h-8 rounded-full border-2 border-white bg-slate-200" src="https://i.pravatar.cc/100?img=12">
                    <img class="w-8 h-8 rounded-full border-2 border-white bg-slate-200" src="https://i.pravatar.cc/100?img=13">
                </div>
                <div class="text-left">
                    <p class="text-[10px] font-black text-slate-800 uppercase tracking-tighter leading-none">4.9/5 Rating</p>
                    <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-1">2k+ Happy Students</p>
                </div>
            </div>
        </div>
    </div>
</section>
