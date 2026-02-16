<div class="space-y-8 p-4 md:p-8 bg-[#F2F5F2] min-h-screen font-sans">
    <!-- Dashboard Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter">Kitchen Analytics</h1>
            <p class="text-xs font-bold text-accent uppercase tracking-[0.2em] mt-1">Birendranagar Service Hub • Surkhet</p>
        </div>
        <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-[12px] shadow-sm border border-slate-100">
            <span class="flex h-2.5 w-2.5 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-primary"></span>
            </span>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-600">Real-time Feed</span>
        </div>
    </div>

    <!-- Main Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Revenue Today -->
        <div class="bg-white p-6 rounded-[12px] shadow-sm border border-slate-100 group hover:shadow-md transition-all">
            <p class="text-[10px] font-black text-accent uppercase tracking-[0.2em] mb-2 group-hover:text-primary transition-colors">Revenue Today</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-black text-slate-800 tracking-tighter">Rs. {{ number_format($stats['revenue']['today']) }}</h3>
                <span @class([
                    'text-[10px] font-black px-2 py-1 rounded-full',
                    'bg-green-50 text-green-600' => $stats['revenue']['today_trend'] >= 0,
                    'bg-red-50 text-red-600' => $stats['revenue']['today_trend'] < 0,
                ])>
                    {{ $stats['revenue']['today_trend'] > 0 ? '+' : '' }}{{ $stats['revenue']['today_trend'] }}%
                </span>
            </div>
        </div>

        <!-- Orders Count -->
        <div class="bg-white p-6 rounded-[12px] shadow-sm border border-slate-100">
            <p class="text-[10px] font-black text-accent uppercase tracking-[0.2em] mb-2">Orders Today</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $stats['orders']['today_count'] }}</h3>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Lifetime: {{ number_format(array_sum($stats['orders']['breakdown'])) }}</p>
            </div>
        </div>

        <!-- Completion Rate -->
        <div class="bg-white p-6 rounded-[12px] shadow-sm border border-slate-100">
            <p class="text-[10px] font-black text-accent uppercase tracking-[0.2em] mb-2">Completion</p>
            <div class="flex items-center gap-3">
                <h3 class="text-3xl font-black text-secondary tracking-tighter">{{ $stats['orders']['completion_rate'] }}%</h3>
                <div class="flex-1 h-2 bg-slate-50 rounded-full overflow-hidden">
                    <div class="h-full bg-secondary" style="width: {{ $stats['orders']['completion_rate'] }}%"></div>
                </div>
            </div>
        </div>

        <!-- Avg Delivery Time -->
        <div class="bg-white p-6 rounded-[12px] shadow-sm border border-slate-100">
            <p class="text-[10px] font-black text-accent uppercase tracking-[0.2em] mb-2">Avg. Delivery</p>
            <div class="flex items-baseline gap-2">
                <h3 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $stats['performance']['avg_delivery_time_mins'] }}</h3>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Minutes</span>
            </div>
        </div>
    </div>

    <!-- Secondary Insights Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Top Products List -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-[12px] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-50 flex justify-between items-center bg-slate-50/20">
                    <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-800">Top Selling Dishes</h4>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Birendranagar Favorites</span>
                </div>
                <div class="divide-y divide-slate-50">
                    @foreach($stats['products']['top_selling'] as $item)
                        <div class="px-6 py-4 flex items-center justify-between hover:bg-slate-50/50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-[8px] bg-slate-50 overflow-hidden border border-slate-100">
                                    <img src="{{ $item->menuItem->image }}" class="w-full h-full object-cover grayscale-[0.2]">
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800 uppercase tracking-tight">{{ $item->menuItem->name }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Rs. {{ number_format($item->menuItem->price) }} per unit</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-black text-primary tracking-tighter">{{ $item->total_qty }}</p>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Units Sold</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Revenue Status Note -->
            <div class="bg-secondary/10 p-6 rounded-[12px] border border-secondary/20">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-secondary/20 rounded-full flex items-center justify-center text-secondary-800">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.407 2.67 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.407-2.67-1" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-secondary-900 uppercase tracking-widest">Total Monthly Revenue</p>
                        <h4 class="text-2xl font-black text-slate-800 tracking-tighter">Rs. {{ number_format($stats['revenue']['this_month']) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rider Fleet Monitor -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-[12px] shadow-sm border border-slate-100">
                <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-800 mb-6 border-b border-slate-50 pb-4">Fleet Pulse</h4>
                
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-slate-50 p-4 rounded-[12px] text-center border border-slate-100">
                        <p class="text-2xl font-black text-slate-800 tracking-tight">{{ $stats['riders']['active_riders'] }}</p>
                        <p class="text-[9px] font-bold text-accent uppercase tracking-widest">Online</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-[12px] text-center border border-slate-100">
                        <p class="text-2xl font-black text-slate-800 tracking-tight">{{ $stats['riders']['idle_riders'] }}</p>
                        <p class="text-[9px] font-bold text-accent uppercase tracking-widest">Idle</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Top Performers</p>
                    @forelse($stats['riders']['top_performers'] as $rider)
                        <div class="flex items-center justify-between group">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-secondary/20 flex items-center justify-center text-[10px] font-black text-secondary-800 border border-secondary/30">
                                    {{ strtoupper(substr($rider->name, 0, 1)) }}
                                </div>
                                <span class="text-[11px] font-black text-slate-700 uppercase tracking-tight group-hover:text-primary transition-colors">{{ $rider->name }}</span>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400">{{ $rider->deliveries_count }} Del.</span>
                        </div>
                    @empty
                        <p class="text-[10px] font-bold text-slate-300 uppercase italic">No active riders found.</p>
                    @endforelse
                </div>
            </div>

            <!-- Performance Indicator -->
            <div class="bg-white p-6 rounded-[12px] shadow-sm border border-slate-100 text-center">
                <p class="text-[10px] font-black text-accent uppercase tracking-[0.2em] mb-3">Average Order Value</p>
                <h4 class="text-3xl font-black text-slate-800 tracking-tighter">Rs. {{ number_format($stats['performance']['avg_order_value']) }}</h4>
                <div class="mt-4 pt-4 border-t border-slate-50">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Birendranagar Service Standard</p>
                </div>
            </div>
        </div>
    </div>
</div>
