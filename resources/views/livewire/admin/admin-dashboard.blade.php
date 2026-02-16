<div class="space-y-10 p-4 sm:p-8 bg-[#F2F5F2] min-h-screen">
    {{-- Top Header Section --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter">Kitchen Admin</h1>
            <p class="text-xs font-bold text-[#ACBAC4] uppercase tracking-[0.2em] mt-1">Birendranagar Service Hub Control</p>
        </div>
        <div class="flex items-center gap-3 bg-white px-5 py-2.5 rounded-[12px] shadow-sm border border-slate-100">
            <div class="w-2.5 h-2.5 rounded-full bg-[#BCD9A2] animate-pulse"></div>
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-600">Hub is Active</span>
        </div>
    </div>

    {{-- Performance Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Revenue Today --}}
        <div class="bg-white p-8 rounded-[12px] shadow-sm border border-slate-100 group transition-all hover:shadow-md">
            <p class="text-[10px] font-black text-[#ACBAC4] uppercase tracking-[0.2em] mb-3 group-hover:text-[#FF9760]">Revenue Today</p>
            <h3 class="text-3xl font-black text-slate-800 tracking-tighter">Rs. {{ number_format($stats['revenue']['today']) }}</h3>
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2">Target: Rs. 15,000</p>
        </div>

        {{-- Orders Today --}}
        <div class="bg-white p-8 rounded-[12px] shadow-sm border border-slate-100">
            <p class="text-[10px] font-black text-[#ACBAC4] uppercase tracking-[0.2em] mb-3">Orders Today</p>
            <h3 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $stats['orders']['today_count'] }} Trips</h3>
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2">Yesterday: {{ $stats['orders']['today_count'] - 2 }}</p>
        </div>

        {{-- Monthly Revenue --}}
        <div class="bg-white p-8 rounded-[12px] shadow-sm border border-slate-100">
            <p class="text-[10px] font-black text-[#ACBAC4] uppercase tracking-[0.2em] mb-3">Monthly Rev.</p>
            <h3 class="text-3xl font-black text-slate-800 tracking-tighter">Rs. {{ number_format($stats['revenue']['this_month']) }}</h3>
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2">Goal Reached: 68%</p>
        </div>

        {{-- Completion Rate --}}
        <div class="bg-white p-8 rounded-[12px] shadow-sm border border-slate-100">
            <p class="text-[10px] font-black text-[#ACBAC4] uppercase tracking-[0.2em] mb-3">Completion</p>
            <div class="flex items-center gap-4">
                <h3 class="text-3xl font-black text-[#BCD9A2] tracking-tighter">{{ $stats['orders']['completion_rate'] }}%</h3>
                <div class="flex-1 h-1.5 bg-slate-50 rounded-full overflow-hidden">
                    <div class="h-full bg-[#BCD9A2]" style="width: {{ $stats['orders']['completion_rate'] }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Detailed Insights --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Top Selling Products --}}
        <div class="lg:col-span-2 bg-white rounded-[12px] shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-50 flex justify-between items-center bg-slate-50/20">
                <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-800">Top Performing Dishes</h4>
                <span class="text-[9px] font-black bg-[#FF9760]/10 text-[#FF9760] px-3 py-1 rounded-full uppercase tracking-widest">Birendranagar Favorites</span>
            </div>
            <div class="divide-y divide-slate-50">
                @foreach($stats['products']['top_selling'] as $index => $item)
                    <div class="px-8 py-6 flex items-center justify-between group hover:bg-slate-50/50 transition-colors">
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 rounded-[8px] overflow-hidden border border-slate-100 bg-slate-50">
                                <img src="{{ $item->menuItem->image }}" class="w-full h-full object-cover grayscale-[0.3] group-hover:grayscale-0 transition-all">
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-800 uppercase tracking-tight">{{ $item->menuItem->name }}</p>
                                <p class="text-[10px] font-bold text-[#ACBAC4] uppercase tracking-widest mt-1">Rs. {{ number_format($item->menuItem->price) }} per plate</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-black text-slate-800 tracking-tighter">{{ $item->total_qty }}</p>
                            <p class="text-[9px] font-black text-[#ACBAC4] uppercase tracking-widest">Units Sold</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Rider Performance Sidebar --}}
        <div class="space-y-8">
            <div class="bg-white p-8 rounded-[12px] shadow-sm border border-slate-100">
                <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-800 mb-8 border-b border-slate-50 pb-4">Fleet Activity</h4>
                
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-slate-50 p-5 rounded-[12px] border border-slate-100 text-center">
                        <p class="text-2xl font-black text-slate-800 tracking-tight">{{ $stats['riders']['active_riders'] }}</p>
                        <p class="text-[9px] font-bold text-[#ACBAC4] uppercase tracking-widest mt-1">Online</p>
                    </div>
                    <div class="bg-slate-50 p-5 rounded-[12px] border border-slate-100 text-center">
                        <p class="text-2xl font-black text-slate-800 tracking-tight">{{ $stats['riders']['idle_riders'] }}</p>
                        <p class="text-[9px] font-bold text-[#ACBAC4] uppercase tracking-widest mt-1">Idle</p>
                    </div>
                </div>

                <div class="space-y-5">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Top Deliveries Today</p>
                    @foreach($stats['riders']['top_performers'] as $rider)
                        <div class="flex items-center justify-between group">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#BCD9A2]/20 flex items-center justify-center text-[10px] font-black text-[#BCD9A2] border border-[#BCD9A2]/30">
                                    {{ strtoupper(substr($rider->name, 0, 1)) }}
                                </div>
                                <span class="text-[11px] font-black text-slate-700 uppercase tracking-tight group-hover:text-[#FF9760] transition-colors">{{ $rider->name }}</span>
                            </div>
                            <span class="text-[10px] font-bold text-[#ACBAC4]">{{ $rider->deliveries_count }} Del.</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Monthly Order Summary --}}
            <div class="bg-white p-8 rounded-[12px] shadow-sm border border-slate-100 text-center">
                <p class="text-[10px] font-black text-[#ACBAC4] uppercase tracking-[0.2em] mb-3">Avg. Order Value</p>
                <h4 class="text-3xl font-black text-slate-800 tracking-tighter">Rs. {{ number_format($stats['performance']['avg_order_value']) }}</h4>
                <div class="mt-6 pt-6 border-t border-slate-50">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Calculated from {{ $stats['orders']['month_count'] }} successful orders</p>
                </div>
            </div>
        </div>
    </div>
</div>