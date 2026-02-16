<div class="bg-white p-6 rounded-card border border-slate-100 shadow-sm">
    <div class="flex justify-between items-start">
        <div>
            <h4 class="font-black text-slate-800 uppercase tracking-tight">Order #{{ $order->id }}</h4>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $order->created_at->diffForHumans() }}</p>
        </div>
        <x-status-badge :status="$order->status" />
    </div>

    <div class="mt-6 flex gap-3">
        {{-- Policy-based Action Logic --}}
        @can('view', $order)
            <button class="bg-slate-50 text-slate-600 px-4 py-2 rounded-card text-[10px] font-black uppercase tracking-widest">
                View Details
            </button>
        @endcan

        @can('accept', $order)
            <button wire:click="acceptOrder({{ $order->id }})" class="bg-secondary text-slate-800 px-4 py-2 rounded-card text-[10px] font-black uppercase tracking-widest shadow-sm">
                Accept Job
            </button>
        @endcan

        @can('cancel', $order)
            <button wire:click="cancelOrder({{ $order->id }})" class="text-red-400 text-[10px] font-black uppercase tracking-widest">
                Cancel
            </button>
        @endcan
    </div>
</div>
