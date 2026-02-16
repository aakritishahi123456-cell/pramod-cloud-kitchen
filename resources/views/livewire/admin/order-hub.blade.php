<div class="space-y-8 animate-in fade-in duration-500">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">Live Orders</h1>
            <p class="text-xs font-bold text-accent uppercase tracking-[0.2em] mt-1">Real-time Logistics Feed</p>
        </div>

        <div class="bg-white p-1 rounded-[14px] border border-slate-100 shadow-sm flex overflow-hidden">
            @foreach(['active' => 'Ongoing', 'completed' => 'Delivered', 'cancelled' => 'Cancelled', 'all' => 'All Orders'] as $key => $label)
                <button 
                    wire:click="$set('filter', '{{ $key }}')"
                    @class([
                        'px-6 py-2.5 text-[10px] font-black uppercase tracking-widest transition-all rounded-[10px]',
                        'bg-slate-800 text-white shadow-lg' => $filter === $key,
                        'text-slate-400 hover:text-slate-600' => $filter !== $key
                    ])
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        @forelse($orders as $order)
            <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 overflow-hidden group hover:shadow-md transition-all">
                <div class="p-8 flex flex-col lg:flex-row gap-8">
                    {{-- Order Metadata --}}
                    <div class="lg:w-1/4 space-y-4">
                        <div class="flex justify-between items-start">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Order #{{ $order->id }}</span>
                            <x-status-badge :status="$order->status" />
                        </div>
                        <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">{{ $order->user->name }}</h3>
                        <p class="text-xs font-bold text-slate-500">{{ $order->delivery_address }}</p>
                        <div class="flex items-center gap-2 text-[10px] font-black text-primary uppercase">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ $order->created_at->diffForHumans() }}
                        </div>
                    </div>

                    {{-- Items List --}}
                    <div class="flex-1 space-y-3">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50 pb-2">Order Items</p>
                        @foreach($order->items as $item)
                            <div class="flex justify-between items-center text-sm">
                                <span class="font-bold text-slate-600">{{ $item->menuItem->name }} <span class="text-slate-300 ml-1">x{{ $item->quantity }}</span></span>
                                <span class="font-black text-slate-800">Rs. {{ number_format($item->price_snapshot * $item->quantity) }}</span>
                            </div>
                        @endforeach
                        <div class="pt-2 mt-2 border-t border-slate-50 flex justify-between items-center">
                            <span class="text-[10px] font-black text-slate-800 uppercase">Total to Collect</span>
                            <span class="text-lg font-black text-slate-800">Rs. {{ number_format($order->total_amount) }}</span>
                        </div>
                    </div>

                    {{-- Action Controls --}}
                    <div class="lg:w-1/4 bg-slate-50/50 p-6 rounded-[20px] space-y-4">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Transition Status</p>
                        
                        <div class="grid grid-cols-1 gap-2">
                            @if($order->status === 'pending')
                                <button wire:click="transitionOrder({{ $order->id }}, 'preparing')" class="w-full py-3 bg-[#BCD9A2] text-slate-800 rounded-xl text-[10px] font-black uppercase tracking-widest hover:brightness-95 transition-all">Start Prep</button>
                            @endif

                            @if($order->status === 'preparing')
                                <button wire:click="transitionOrder({{ $order->id }}, 'assigned')" class="w-full py-3 bg-primary text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:brightness-95 shadow-lg shadow-primary/20 transition-all">Mark Ready</button>
                            @endif

                            @if($order->status === 'delivering')
                                <button wire:click="transitionOrder({{ $order->id }}, 'completed')" class="w-full py-3 bg-slate-800 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:brightness-110 transition-all">Confirm Delivery</button>
                            @endif

                            @if(!in_array($order->status, ['completed', 'cancelled']))
                                <button 
                                    wire:confirm="Cancel order #{{ $order->id }}?"
                                    wire:click="transitionOrder({{ $order->id }}, 'cancelled')" 
                                    class="w-full py-3 text-red-400 text-[10px] font-black uppercase tracking-widest hover:text-red-600 transition-all"
                                >
                                    Cancel Order
                                </button>
                            @endif

                            @if($order->status === 'completed' || $order->status === 'cancelled')
                                <p class="text-[10px] font-bold text-slate-300 uppercase italic text-center py-4">No actions available</p>
                            @endif
                        </div>

                        @if($order->rider)
                             <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-[10px] font-black text-slate-400 border border-slate-100">
                                    {{ substr($order->rider->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-800 uppercase leading-none">{{ $order->rider->name }}</p>
                                    <p class="text-[9px] font-bold text-slate-400 uppercase mt-1">Rider Assigned</p>
                                </div>
                             </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="py-32 text-center bg-white rounded-[24px] border-2 border-dashed border-slate-100">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-200">
                     <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                </div>
                <h3 class="text-lg font-black text-slate-400 uppercase tracking-tighter">No orders found</h3>
                <p class="text-xs text-slate-300 font-bold uppercase tracking-widest mt-2">Adjust your filters to see more orders</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $orders->links() }}
    </div>
</div>