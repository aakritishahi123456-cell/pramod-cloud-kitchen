<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6">
    <div class="mb-10">
        <h1 class="text-4xl font-black text-slate-800 tracking-tighter uppercase">Finalize Order</h1>
        <p class="text-xs font-bold text-accent uppercase tracking-[0.2em] mt-2">Birendranagar Local Delivery Hub</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        {{-- Left: Details Form --}}
        <div class="lg:col-span-7 space-y-8">
            {{-- Delivery Address Card --}}
            <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 p-8 space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight">Drop-off Location</h3>
                </div>

                <div class="space-y-4">
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Be specific for faster delivery</p>
                    <textarea 
                        wire:model="address"
                        class="w-full p-6 bg-slate-50 border border-slate-100 rounded-[16px] focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition-all text-sm h-36 font-medium placeholder:text-slate-300"
                        placeholder="e.g. MWU Girls Hostel 2, Block B, Room 302. Near the campus main gate."
                    ></textarea>
                    @error('address') <p class="text-[10px] text-red-500 font-bold uppercase tracking-widest mt-2 ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="bg-secondary/10 p-5 rounded-[16px] border border-secondary/20 flex items-center gap-4 group">
                    <div class="w-10 h-10 rounded-full bg-secondary/20 flex items-center justify-center text-secondary-800 group-hover:scale-110 transition-transform">
                         <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                          <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                          <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-secondary-900 font-black uppercase tracking-widest">Payment Method</p>
                        <p class="text-sm font-black text-slate-700">Cash on Delivery (Only)</p>
                    </div>
                </div>
            </div>

            {{-- Cart Summary List --}}
            <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20">
                    <h3 class="text-[11px] font-black uppercase tracking-widest text-slate-400">Items in Basket</h3>
                </div>
                <div class="divide-y divide-slate-50">
                    @foreach($items as $item)
                        <div class="p-6 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0 bg-slate-100">
                                <img src="{{ $item->menuItem->thumbnail_url }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-black text-slate-800 uppercase tracking-tight truncate">{{ $item->menuItem->name }}</h4>
                                <p class="text-[10px] font-bold text-slate-400 uppercase">{{ $item->quantity }} x Rs. {{ number_format($item->price_snapshot) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-black text-slate-800">Rs. {{ number_format($item->quantity * $item->price_snapshot) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right: Sticky Summary --}}
        <div class="lg:col-span-5">
            <div class="bg-white rounded-[24px] shadow-xl border border-slate-100 p-10 sticky top-28 space-y-8">
                <div class="space-y-4">
                    <div class="flex justify-between items-center text-slate-400">
                        <span class="text-[10px] font-black uppercase tracking-widest">Order Subtotal</span>
                        <span class="text-sm font-bold tracking-tight">Rs. {{ number_format($total - 30) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-400">
                        <span class="text-[10px] font-black uppercase tracking-widest">Local Delivery Fee</span>
                        <span class="text-sm font-bold tracking-tight">Rs. 30</span>
                    </div>
                    <div class="pt-6 border-t border-slate-100 flex justify-between items-end">
                        <div>
                            <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-1">Total to Pay</p>
                            <h2 class="text-4xl font-black text-slate-800 tracking-tighter leading-none">Rs. {{ number_format($total) }}</h2>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <button 
                        wire:click="placeOrder"
                        wire:loading.attr="disabled"
                        class="w-full bg-[#FF9760] text-white py-5 rounded-[18px] font-black text-xs uppercase tracking-[0.3em] shadow-2xl shadow-primary/30 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3 group"
                    >
                        <span wire:loading.remove wire:target="placeOrder">Place Order Now</span>
                        <span wire:loading wire:target="placeOrder" class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin"></span>
                        <svg wire:loading.remove wire:target="placeOrder" class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </button>

                    <div class="text-center space-y-2">
                        <p class="text-[9px] font-bold text-slate-300 uppercase tracking-widest">By clicking, you confirm order details</p>
                        <div class="flex items-center justify-center gap-2 text-[#BCD9A2]">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                            <span class="text-[10px] font-black uppercase tracking-widest">Hyperlocal Secure Platform</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>