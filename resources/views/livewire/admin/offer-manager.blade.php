
<div class="space-y-8 p-4 md:p-8 bg-[#F2F5F2] min-h-screen font-sans">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">Daily Offers</h1>
            <p class="text-xs font-bold text-[#ACBAC4] uppercase tracking-[0.2em] mt-1">Manage discounts and seasonal deals</p>
        </div>
        <button 
            wire:click="openCreate"
            class="bg-slate-800 text-white px-8 py-3.5 rounded-[12px] font-black text-xs uppercase tracking-widest shadow-xl shadow-slate-800/20 hover:scale-[1.02] transition-all flex items-center gap-2"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M12 4v16m8-8H4" /></svg>
            Create New Offer
        </button>
    </div>

    <div class="bg-white rounded-card border border-slate-100 overflow-hidden shadow-sm">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 font-black uppercase text-[10px] tracking-[0.2em]">
                <tr class="border-b border-slate-100">
                    <th class="px-8 py-5">Item</th>
                    <th class="px-8 py-5">Discount</th>
                    <th class="px-8 py-5">Period</th>
                    <th class="px-8 py-5">Status</th>
                    <th class="px-8 py-5">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($offers as $offer)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg bg-slate-100 overflow-hidden border border-slate-200">
                                    <img src="{{ $offer->menuItem->thumbnail_url }}" class="w-full h-full object-cover">
                                </div>
                                <p class="text-sm font-black text-slate-800 uppercase">{{ $offer->menuItem->name }}</p>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-[10px] font-black">
                                {{ $offer->discount_type === 'percent' ? $offer->discount_value.'%' : 'Rs. '.$offer->discount_value }} OFF
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                {{ $offer->start_date->format('M d, H:i') }} - {{ $offer->end_date->format('M d, H:i') }}
                            </p>
                        </td>
                        <td class="px-8 py-6">
                            @if($offer->is_active && $offer->end_date->isFuture() && $offer->start_date->isPast())
                                <span class="bg-green-50 text-green-600 px-2.5 py-1 rounded text-[10px] font-black uppercase tracking-wider">Live Now</span>
                            @else
                                <span class="bg-slate-50 text-slate-400 px-2.5 py-1 rounded text-[10px] font-black uppercase tracking-wider">Inactive</span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex gap-2">
                                <button wire:click="edit({{ $offer->id }})" class="p-2 text-slate-400 hover:text-slate-600">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </button>
                                <button wire:confirm="Remove this offer?" wire:click="delete({{ $offer->id }})" class="p-2 text-red-300 hover:text-red-500">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($isFormOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="bg-white w-full max-w-lg rounded-card shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                    <h3 class="font-black text-slate-800 text-lg uppercase tracking-tight">{{ $editingId ? 'Edit Offer' : 'Create Offer' }}</h3>
                    <button wire:click="$set('isFormOpen', false)" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form wire:submit="save" class="p-8 space-y-6">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Select Dish</label>
                        <select wire:model="menu_item_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm">
                            <option value="">Choose item...</option>
                            @foreach($menuItems as $item)
                                <option value="{{ $item->id }}">{{ $item->name }} (Rs. {{ $item->price }})</option>
                            @endforeach
                        </select>
                        @error('menu_item_id') <p class="text-[9px] text-red-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Type</label>
                            <select wire:model="discount_type" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm">
                                <option value="percent">Percentage (%)</option>
                                <option value="fixed">Fixed Amount (Rs.)</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Value</label>
                            <input type="number" wire:model="discount_value" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm">
                            @error('discount_value') <p class="text-[9px] text-red-500 font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Start Date</label>
                            <input type="datetime-local" wire:model="start_date" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">End Date</label>
                            <input type="datetime-local" wire:model="end_date" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm">
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input type="checkbox" wire:model="is_active" id="is_active" class="w-5 h-5 accent-primary">
                        <label for="is_active" class="text-[10px] font-black text-slate-600 uppercase tracking-widest cursor-pointer">Active Offer</label>
                    </div>

                    <div class="pt-6 flex gap-4">
                        <button type="button" wire:click="$set('isFormOpen', false)" class="flex-1 py-4 border border-slate-100 text-slate-400 rounded-card text-[10px] font-black uppercase tracking-widest">Cancel</button>
                        <button type="submit" class="flex-1 py-4 bg-primary text-white rounded-card text-[10px] font-black uppercase tracking-widest shadow-xl shadow-primary/20">Save Offer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
