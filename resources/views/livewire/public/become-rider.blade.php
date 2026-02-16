<div class="max-w-4xl mx-auto py-12 px-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-8">
            <h1 class="text-5xl font-black text-slate-800 tracking-tighter leading-[1.1]">
                Ride with <br/><span class="text-primary underline decoration-secondary/30 decoration-8 underline-offset-4">Pramod Kitchen.</span>
            </h1>
            <p class="text-slate-500 text-lg font-medium leading-relaxed">
                Join Birendranagar's fastest growing delivery fleet. Flexible hours, great pay, and a local team.
            </p>
            
            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-secondary/20 rounded-card flex items-center justify-center text-secondary-800 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.407 2.67 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.407-2.67-1" /></svg>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 uppercase text-xs tracking-widest">Weekly Payouts</h4>
                        <p class="text-sm text-slate-400 font-medium">Get paid every Sunday directly to your bank or eSewa.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-primary/10 rounded-card flex items-center justify-center text-primary flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2.5} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 uppercase text-xs tracking-widest">Flexible Hours</h4>
                        <p class="text-sm text-slate-400 font-medium">Choose when you want to deliver. Peak times are lunch and dinner.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-10 rounded-card border border-slate-100 shadow-2xl relative overflow-hidden">
            @if($submitted)
                <div class="text-center space-y-6 py-12 animate-in zoom-in-95 duration-500">
                    <div class="w-20 h-20 bg-secondary/20 rounded-full flex items-center justify-center mx-auto text-secondary">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" /></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">Application Sent!</h3>
                    <p class="text-slate-500 font-medium text-sm">Our fleet manager will call you within 24 hours to schedule an interview.</p>
                    <button wire:click="$set('submitted', false)" class="text-[10px] font-black uppercase tracking-[0.2em] text-primary hover:underline">Send another application</button>
                </div>
            @else
                <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight mb-8">Join the Fleet</h3>
                <form wire:submit.prevent="submit" class="space-y-6">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Full Name</label>
                        <input wire:model="name" type="text" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm focus:ring-4 focus:ring-primary/10 outline-none">
                        @error('name') <span class="text-[10px] text-red-500 font-bold uppercase">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Phone Number</label>
                        <input wire:model="phone" type="tel" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm focus:ring-4 focus:ring-primary/10 outline-none">
                        @error('phone') <span class="text-[10px] text-red-500 font-bold uppercase">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Bike Number</label>
                            <input wire:model="bike_number" type="text" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm focus:ring-4 focus:ring-primary/10 outline-none">
                            @error('bike_number') <span class="text-[10px] text-red-500 font-bold uppercase">{{ $message }}</span> @enderror
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Primary Area</label>
                            <select wire:model="area" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm focus:ring-4 focus:ring-primary/10 outline-none">
                                <option value="">Select Area</option>
                                <option value="MWU Campus">MWU Campus</option>
                                <option value="Birendranagar-12">Birendranagar-12</option>
                                <option value="Airport Area">Airport Area</option>
                                <option value="Kala Gaun">Kala Gaun</option>
                            </select>
                            @error('area') <span class="text-[10px] text-red-500 font-bold uppercase">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-slate-800 text-white py-4 rounded-card font-black text-[11px] uppercase tracking-[0.2em] shadow-xl shadow-slate-800/20 hover:brightness-110 active:scale-95 transition-all">
                        Apply Now
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>