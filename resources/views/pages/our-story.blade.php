
@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-12 py-12 px-4 animate-in fade-in duration-700">
    <header className="text-center space-y-4">
        <h1 class="text-4xl md:text-5xl font-black text-slate-800 tracking-tighter text-center">
            Real Food for <br/><span class="text-[#FF9760] underline decoration-[#BCD9A2]/30 decoration-8 underline-offset-4">Birendranagar Students.</span>
        </h1>
        <p class="text-slate-500 font-bold uppercase text-[10px] tracking-[0.2em] text-center mt-4">Pramod Cloud Kitchen • Est. 2024</p>
    </header>

    <section class="bg-white p-8 md:p-12 rounded-[12px] shadow-sm border border-slate-100 space-y-8 mt-12">
        <div class="space-y-6">
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">How we started</h2>
            <p class="text-slate-600 leading-relaxed font-medium">
                Pramod Kitchen didn't start in a corporate boardroom. It started in a small kitchen near the Mid-Western University campus. We saw students struggling to find fresh, hygienic, and affordable food between classes.
            </p>
            <p class="text-slate-600 leading-relaxed font-medium">
                We decided to build something different: A 100% cloud kitchen focused on speed without compromising on the local Surkhet flavor. No fancy dining room—just a professional hub dedicated to cooking and delivering.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6">
            <div class="bg-[#F2F5F2] p-6 rounded-[12px] border border-slate-50">
                <h3 class="font-black text-slate-800 text-xs uppercase tracking-widest mb-3">Our Mission</h3>
                <p class="text-sm text-slate-500 leading-relaxed font-medium">To deliver high-quality, local meals to every student hostel and home in Birendranagar within 40 minutes.</p>
            </div>
            <div class="bg-[#F2F5F2] p-6 rounded-[12px] border border-slate-50">
                <h3 class="font-black text-slate-800 text-xs uppercase tracking-widest mb-3">Local Support</h3>
                <p class="text-sm text-slate-500 leading-relaxed font-medium">We source our vegetables from local Surkhet farmers and use traditional spices from the region.</p>
            </div>
        </div>
    </section>

    <section class="text-center bg-slate-800 text-white p-12 rounded-[12px] shadow-xl space-y-6">
        <h2 class="text-3xl font-black tracking-tighter uppercase">Freshness is non-negotiable.</h2>
        <p class="text-slate-400 max-w-xl mx-auto font-medium">
            Every order is prepared fresh. We don't pre-cook our meals. When you click order, our chefs start the fire.
        </p>
        <div class="pt-4">
            <div class="inline-flex items-center gap-4 bg-white/10 px-6 py-3 rounded-full border border-white/20">
                <span class="w-2.5 h-2.5 bg-[#BCD9A2] rounded-full animate-pulse"></span>
                <span class="text-[10px] font-black uppercase tracking-widest">Hub is currently open</span>
            </div>
        </div>
    </section>
</div>
@endsection
