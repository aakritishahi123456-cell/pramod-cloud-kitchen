<div wire:poll.10s class="space-y-8 py-4">
    {{-- Main Progress Feed --}}
    <div class="relative">
        {{-- Background Line --}}
        <div class="absolute left-6 top-2 bottom-2 w-0.5 bg-slate-100"></div>

        <div class="space-y-10 relative">
            @foreach($steps as $index => $step)
                @php
                    $stepRank = $index + 1;
                    $isCompleted = $currentRank >= $stepRank;
                    $isCurrent = $currentRank === $stepRank;
                    $log = $order->statusLogs->where('new_status', $step['status'])->first();
                    // Fallback for assigned/accepted overlap
                    if($step['status'] === 'assigned' && !$log) {
                        $log = $order->statusLogs->where('new_status', 'accepted')->first();
                    }
                @endphp

                <div class="flex items-start gap-6 group">
                    {{-- Step Circle Icon --}}
                    <div @class([
                        'relative z-10 w-12 h-12 rounded-full flex items-center justify-center transition-all duration-700',
                        'bg-primary text-white shadow-xl shadow-primary/20 scale-110' => $isCurrent,
                        'bg-secondary text-slate-800' => $isCompleted && !$isCurrent,
                        'bg-white border-2 border-slate-100 text-slate-200' => !$isCompleted,
                    ])>
                        @if($isCurrent)
                            <div class="absolute inset-0 rounded-full bg-primary animate-ping opacity-25"></div>
                        @endif

                        @switch($step['icon'])
                            @case('received')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                @break
                            @case('prep')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>
                                @break
                            @case('rider')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                                @break
                            @case('delivery')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                @break
                            @case('done')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                @break
                        @endswitch
                    </div>

                    {{-- Step Text --}}
                    <div class="flex-1 pt-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 @class([
                                    'text-xs font-black uppercase tracking-widest leading-none',
                                    'text-slate-800' => $isCompleted,
                                    'text-slate-300' => !$isCompleted
                                ])>{{ $step['label'] }}</h4>
                                @if($isCurrent)
                                    <p class="text-[10px] font-bold text-primary uppercase mt-1 animate-pulse tracking-widest">In Progress</p>
                                @elseif($isCompleted && $log)
                                    <p class="text-[10px] font-bold text-slate-400 uppercase mt-1 tracking-widest">{{ $log->created_at->format('h:i A') }}</p>
                                @endif
                            </div>
                        </div>
                        
                        @if($isCurrent && $step['status'] === 'preparing')
                            <div class="mt-4 bg-slate-50 border border-slate-100 p-4 rounded-xl">
                                <p class="text-[10px] font-medium text-slate-500 leading-relaxed italic">"Our chef is carefully crafting your meal with local spices. Hang tight!"</p>
                            </div>
                        @endif

                        @if($isCompleted && $step['status'] === 'assigned' && $order->rider)
                             <div class="mt-4 flex items-center gap-3 bg-secondary/10 px-4 py-3 rounded-xl border border-secondary/20 animate-in slide-in-from-left-2">
                                <div class="w-8 h-8 rounded-full bg-secondary flex items-center justify-center text-[10px] font-black">
                                    {{ substr($order->rider->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-800 uppercase leading-none">{{ $order->rider->name }}</p>
                                    <p class="text-[9px] font-bold text-secondary-800 uppercase tracking-widest mt-1">Your Delivery Partner</p>
                                </div>
                                <a href="tel:{{ $order->rider->phone }}" class="ml-auto p-2 bg-white rounded-lg shadow-sm border border-slate-100 text-slate-400 hover:text-primary transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                </a>
                             </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @if($order->status === 'cancelled')
        <div class="mt-6 bg-red-50 border border-red-100 p-6 rounded-[16px] text-center">
            <h4 class="text-sm font-black text-red-600 uppercase tracking-widest">Order Cancelled</h4>
            <p class="text-xs font-medium text-red-400 mt-1 italic">"{{ $order->statusLogs->where('new_status', 'cancelled')->first()?->reason ?? 'Order could not be fulfilled.' }}"</p>
        </div>
    @endif
</div>