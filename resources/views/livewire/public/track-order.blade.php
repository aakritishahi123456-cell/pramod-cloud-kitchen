<div class="max-w-2xl mx-auto py-12 px-6 animate-in fade-in duration-700">
    <div class="text-center mb-12 space-y-4">
        <div class="inline-flex items-center gap-2 bg-secondary/10 px-4 py-1.5 rounded-full border border-secondary/20 mb-2">
            <span class="w-1.5 h-1.5 bg-secondary rounded-full animate-pulse"></span>
            <span class="text-[9px] font-black uppercase tracking-[0.2em] text-secondary-800">Live Logistics Feed</span>
        </div>
        <h1 class="text-5xl font-black text-slate-800 tracking-tighter">Your Food Journey</h1>
        <p class="text-slate-400 font-bold uppercase text-[10px] tracking-[0.3em]">Birendranagar • Surkhet Tracking System</p>
    </div>

    <div class="bg-white p-10 rounded-[28px] border border-slate-100 shadow-2xl shadow-slate-200/50">
        <form wire:submit.prevent="track" class="space-y-6">
            <div class="relative group">
                <input 
                    wire:model="orderId"
                    type="text" 
                    placeholder="Enter Order ID (e.g. 1234)"
                    class="w-full pl-8 pr-28 py-6 bg-slate-50 border border-slate-100 rounded-[20px] text-xl font-black tracking-widest placeholder:font-bold placeholder:tracking-normal placeholder:text-slate-300 focus:ring-4 focus:ring-primary/10 focus:bg-white outline-none transition-all uppercase"
                >
                <button 
                    type="submit"
                    wire:loading.attr="disabled"
                    class="absolute right-3 top-3 bottom-3 bg-slate-800 text-white px-8 rounded-[14px] text-[10px] font-black uppercase tracking-widest hover:bg-primary transition-all shadow-xl shadow-slate-800/20 active:scale-95 flex items-center gap-2"
                >
                    <span wire:loading.remove wire:target="track">Track</span>
                    <span wire:loading wire:target="track" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                </button>
            </div>

            @if($error)
                <p class="text-[10px] font-black text-red-500 uppercase tracking-widest text-center animate-in slide-in-from-top-2">{{ $error }}</p>
            @endif
        </form>

        @if($order)
            <div class="mt-12 space-y-10 animate-in fade-in slide-in-from-bottom-4 duration-700">
                <div class="flex justify-between items-end border-b border-slate-50 pb-8">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Live Order</p>
                        <h2 class="text-3xl font-black text-slate-800 tracking-tighter mt-1 uppercase">#{{ $order->id }}</h2>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Est. Delivery</p>
                        <p class="text-sm font-black text-primary uppercase mt-1">35-40 Minutes</p>
                    </div>
                </div>

                @livewire('order-status-timeline', ['orderId' => $order->id])

                <div class="bg-slate-50 p-6 rounded-[20px] border border-slate-100">
                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Order Items</h4>
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-slate-600 uppercase">{{ $item->menuItem->name }} <span class="text-slate-300 ml-1">x {{ $item->quantity }}</span></span>
                                <span class="text-xs font-black text-slate-800">Rs. {{ number_format($item->price_snapshot * $item->quantity) }}</span>
                            </div>
                        @endforeach
                        <div class="pt-3 mt-3 border-t border-slate-200 flex justify-between items-center">
                            <span class="text-[10px] font-black text-slate-800 uppercase">Total to Pay (COD)</span>
                            <span class="text-lg font-black text-slate-800">Rs. {{ number_format($order->total_amount) }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4 text-slate-300 justify-center pt-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    <p class="text-[9px] font-black uppercase tracking-[0.3em]">Hyperlocal Encrypted Feed</p>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-12 text-center">
        <p class="text-xs font-medium text-slate-400">Issues with tracking? <a href="{{ route('support') }}" class="text-primary font-black uppercase tracking-widest ml-1 hover:underline">Contact Support</a></p>
    </div>
</div>