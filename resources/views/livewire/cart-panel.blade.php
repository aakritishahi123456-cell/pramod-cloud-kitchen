<div class="bg-white rounded-card shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
        <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-800">Your Basket</h3>
        <span class="text-[10px] font-bold text-accent uppercase tracking-widest">{{ $items->count() }} items</span>
    </div>

    <div class="divide-y divide-slate-50 max-h-[60vh] overflow-y-auto no-scrollbar">
        @forelse($items as $item)
            <div class="p-5 flex items-center gap-4 group">
                <div class="w-16 h-16 rounded-lg bg-slate-50 overflow-hidden border border-slate-100 flex-shrink-0">
                    <img src="{{ $item->menuItem->thumbnail_url }}" class="w-full h-full object-cover">
                </div>
                
                <div class="flex-1 min-w-0">
                    <h4 class="text-sm font-black text-slate-800 uppercase tracking-tight truncate">{{ $item->menuItem->name }}</h4>
                    <p class="text-[10px] font-bold text-primary uppercase mt-0.5">Rs. {{ number_format($item->price_snapshot) }}</p>
                </div>

                <div class="flex flex-col items-end gap-2">
                    <div class="flex items-center gap-2 bg-slate-50 p-1 rounded-lg border border-slate-100">
                        <button wire:click="decrement({{ $item->id }})" class="w-6 h-6 flex items-center justify-center bg-white rounded shadow-sm text-slate-400 hover:text-primary transition-colors">-</button>
                        <span class="text-xs font-black text-slate-700 w-4 text-center">{{ $item->quantity }}</span>
                        <button wire:click="increment({{ $item->id }})" class="w-6 h-6 flex items-center justify-center bg-white rounded shadow-sm text-slate-400 hover:text-primary transition-colors">+</button>
                    </div>
                    <button wire:click="removeItem({{ $item->id }})" class="text-[8px] font-black text-red-300 uppercase tracking-widest hover:text-red-500 transition-colors">Remove</button>
                </div>
            </div>
        @empty
            <div class="p-12 text-center">
                <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                </div>
                <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest leading-relaxed">Your basket is empty.<br>Add some delicious biryani!</p>
            </div>
        @endforelse
    </div>

    @if($items->isNotEmpty())
        <div class="p-6 bg-slate-50/50 border-t border-slate-100 space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-[10px] font-black text-accent uppercase tracking-widest">Total Amount</span>
                <span class="text-xl font-black text-slate-800 tracking-tighter">Rs. {{ number_format($total) }}</span>
            </div>
            
            <a href="{{ route('checkout') }}" class="block w-full bg-primary text-white text-center py-4 rounded-card font-black text-[11px] uppercase tracking-[0.2em] shadow-xl shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
                Proceed to Checkout
            </a>
        </div>
    @endif
</div>