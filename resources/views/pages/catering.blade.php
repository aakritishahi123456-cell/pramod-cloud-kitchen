
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-12 py-12 px-4 animate-in fade-in duration-700 pb-20">
    <header class="text-center space-y-4">
        <h1 class="text-4xl md:text-6xl font-black text-slate-800 tracking-tighter">
            Feeding the <br/><span class="text-[#FF9760] underline decoration-[#BCD9A2]/30 decoration-8 underline-offset-4">Whole Group.</span>
        </h1>
        <p class="text-slate-500 font-bold uppercase text-[10px] tracking-[0.2em] mt-4">Catering & Group Orders for Surkhet</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mt-12">
        <section class="bg-white p-10 rounded-[12px] shadow-sm border border-slate-100 flex flex-col justify-between">
            <div class="space-y-6">
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Hostel & Campus Parties</h2>
                <p class="text-slate-600 leading-relaxed font-medium">
                    Celebrating a birthday in the girls' hostel? Having a department meeting at MWU? We specialize in bulk orders of Momos, Biryani, and Snacks.
                </p>
                <ul class="space-y-4 pt-4">
                    <li class="flex items-center gap-3 text-sm font-bold text-slate-700">
                        <svg class="w-5 h-5 text-[#BCD9A2]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="3" d="M5 13l4 4L19 7" /></svg>
                        Custom Menus Available
                    </li>
                    <li class="flex items-center gap-3 text-sm font-bold text-slate-700">
                        <svg class="w-5 h-5 text-[#BCD9A2]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="3" d="M5 13l4 4L19 7" /></svg>
                        Scheduled Time-Slots
                    </li>
                    <li class="flex items-center gap-3 text-sm font-bold text-slate-700">
                        <svg class="w-5 h-5 text-[#BCD9A2]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="3" d="M5 13l4 4L19 7" /></svg>
                        Bulk Pricing Discounts
                    </li>
                </ul>
            </div>
            <div class="pt-10">
                <a href="tel:+9779840000000" class="block text-center bg-[#FF9760] text-white py-5 rounded-[12px] font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-[#FF9760]/20 hover:brightness-105 transition-all">
                    Call Hub Manager
                </a>
            </div>
        </section>

        <section class="bg-[#F2F5F2] p-10 rounded-[12px] border border-slate-200 space-y-8">
            <h3 class="font-black text-slate-800 text-lg uppercase tracking-tight">The Catering Menu</h3>
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-[12px] shadow-sm border border-slate-100 flex justify-between items-start group">
                    <div>
                        <h4 class="font-black text-slate-800 uppercase text-sm">The Momo Feast</h4>
                        <p class="text-xs text-slate-400 mt-1 font-medium">50+ Steamed or Jhol Momos.</p>
                    </div>
                    <span class="text-[10px] font-black text-[#FF9760] uppercase">Rs. 700+</span>
                </div>
                <div class="bg-white p-6 rounded-[12px] shadow-sm border border-slate-100 flex justify-between items-start group">
                    <div>
                        <h4 class="font-black text-slate-800 uppercase text-sm">Biryani Bucket</h4>
                        <p class="text-xs text-slate-400 mt-1 font-medium">Family-sized for 4-6 people.</p>
                    </div>
                    <span class="text-[10px] font-black text-[#FF9760] uppercase">Rs. 1,200+</span>
                </div>
            </div>
            <p class="text-[10px] text-center text-slate-400 font-bold uppercase tracking-widest leading-relaxed">
                Minimum 24 hours notice required for large orders.
            </p>
        </section>
    </div>
</div>
@endsection
