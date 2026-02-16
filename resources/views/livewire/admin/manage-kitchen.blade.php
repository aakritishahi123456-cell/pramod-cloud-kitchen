<div class="max-w-4xl space-y-10 animate-in fade-in duration-500">
    <div>
        <h1 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">Hub Settings</h1>
        <p class="text-xs font-bold text-accent uppercase tracking-[0.2em] mt-1">Birendranagar Operation Control</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        {{-- Status Card --}}
        <div class="md:col-span-1 bg-white p-8 rounded-[24px] shadow-sm border border-slate-100 flex flex-col justify-between">
            <div class="space-y-4">
                <p class="text-[10px] font-black text-accent uppercase tracking-[0.2em]">Live Status</p>
                <div class="flex items-center gap-3">
                    <div @class([
                        'w-3 h-3 rounded-full',
                        'bg-secondary animate-pulse' => $status === 'open',
                        'bg-red-400' => $status === 'closed'
                    ])></div>
                    <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tight">
                        {{ $status === 'open' ? 'Active' : 'Offline' }}
                    </h3>
                </div>
                <p class="text-[10px] font-medium text-slate-400 leading-relaxed italic">
                    {{ $status === 'open' ? 'Customers can place orders now.' : 'Kitchen is currently closed for new orders.' }}
                </p>
            </div>

            <button 
                wire:click="toggleStatus"
                @class([
                    'mt-8 w-full py-4 rounded-card font-black text-[10px] uppercase tracking-widest transition-all',
                    'bg-red-50 text-red-600 hover:bg-red-100' => $status === 'open',
                    'bg-secondary/20 text-secondary-800 hover:bg-secondary/30' => $status === 'closed'
                ])
            >
                {{ $status === 'open' ? 'Close Kitchen' : 'Open Kitchen' }}
            </button>
        </div>

        {{-- Details Form --}}
        <div class="md:col-span-2 bg-white p-10 rounded-[24px] shadow-sm border border-slate-100">
            <form wire:submit="update" class="space-y-8">
                <div class="space-y-6">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Kitchen Brand Name</label>
                        <input wire:model="name" type="text" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-lg text-sm font-bold outline-none focus:ring-4 focus:ring-primary/10">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Physical Hub Address</label>
                        <textarea wire:model="address" rows="3" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-lg text-sm font-medium outline-none focus:ring-4 focus:ring-primary/10 resize-none"></textarea>
                        <p class="text-[9px] font-bold text-slate-300 uppercase tracking-widest mt-2">This address is visible to riders for order pickup.</p>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="bg-slate-800 text-white px-10 py-4 rounded-card font-black text-xs uppercase tracking-widest shadow-xl shadow-slate-800/20 hover:scale-[1.02] transition-all">
                        Sync Hub Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-primary/5 p-8 rounded-[24px] border border-primary/10 flex items-center gap-6">
        <div class="w-12 h-12 bg-primary/10 text-primary rounded-full flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
        <div>
            <h4 class="text-[11px] font-black text-slate-800 uppercase tracking-[0.2em]">Operational Tip</h4>
            <p class="text-sm text-slate-500 font-medium leading-relaxed mt-1">Closing the kitchen will immediately disable the "Add to Basket" button for all customers in Birendranagar. Use this during power outages or extreme peak loads.</p>
        </div>
    </div>
</div>