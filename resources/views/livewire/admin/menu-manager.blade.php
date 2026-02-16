<div class="space-y-8 animate-in fade-in duration-500">
    {{-- Header Section --}}
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">Menu Inventory</h1>
            <p class="text-xs font-bold text-accent uppercase tracking-[0.2em] mt-1">Birendranagar Service Hub Control</p>
        </div>
        <div class="flex gap-4">
            <div class="relative group">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search dishes..." class="pl-10 pr-4 py-3.5 bg-white border border-slate-100 rounded-card text-[11px] font-black uppercase tracking-widest outline-none focus:ring-4 focus:ring-primary/10 shadow-sm transition-all">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            <button wire:click="openCreate" class="bg-slate-800 text-white px-8 py-4 rounded-card font-black text-xs uppercase tracking-widest shadow-xl shadow-slate-800/20 hover:scale-[1.02] transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M12 4v16m8-8H4" /></svg>
                Add New Dish
            </button>
        </div>
    </div>

    {{-- Bulk Actions Bar --}}
    @if(count($selectedItems) > 0)
        <div class="bg-white p-5 rounded-[24px] shadow-2xl border border-primary/20 flex items-center justify-between animate-in slide-in-from-top-4 sticky top-24 z-50">
            <div class="flex items-center gap-4 pl-3">
                <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center text-primary font-black text-xs">
                    {{ count($selectedItems) }}
                </div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Selected Items</p>
            </div>
            <div class="flex gap-3">
                <button wire:click="bulkToggleAvailability(true)" class="px-6 py-2.5 bg-green-50 text-green-600 rounded-[12px] text-[10px] font-black uppercase tracking-widest hover:bg-green-100 transition-all">Activate</button>
                <button wire:click="bulkToggleAvailability(false)" class="px-6 py-2.5 bg-orange-50 text-orange-600 rounded-[12px] text-[10px] font-black uppercase tracking-widest hover:bg-orange-100 transition-all">Deactivate</button>
                <button 
                    wire:confirm="Are you sure? This will permanently delete {{ count($selectedItems) }} items." 
                    wire:click="bulkDelete" 
                    class="px-6 py-2.5 bg-red-50 text-red-600 rounded-[12px] text-[10px] font-black uppercase tracking-widest hover:bg-red-100 transition-all"
                >Delete All</button>
                <button wire:click="$set('selectedItems', [])" class="px-6 py-2.5 text-slate-400 text-[10px] font-black uppercase tracking-widest hover:underline">Cancel</button>
            </div>
        </div>
    @endif

    {{-- Grid View --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @forelse($items as $item)
            <div class="bg-white rounded-[20px] shadow-sm border border-slate-100 overflow-hidden flex flex-col group relative @if(in_array($item->id, $selectedItems)) ring-4 ring-primary/20 border-primary @endif">
                {{-- Card Checkbox --}}
                <div class="absolute top-4 left-4 z-10">
                    <input type="checkbox" wire:model.live="selectedItems" value="{{ $item->id }}" class="w-5 h-5 rounded-lg border-2 border-white bg-white/20 backdrop-blur-md accent-primary cursor-pointer transition-transform hover:scale-110">
                </div>

                <div class="h-44 relative bg-slate-50">
                    <img src="{{ $item->thumbnail_url }}" class="w-full h-full object-cover">
                    <div class="absolute top-4 right-4 flex gap-2">
                        @if($item->is_veg)
                            <span class="bg-green-100 text-green-700 p-1.5 rounded-full border border-green-200 shadow-sm">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><circle cx="10" cy="10" r="10"/></svg>
                            </span>
                        @endif
                        <span class="bg-white/90 backdrop-blur-md px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest text-slate-800 shadow-sm border border-slate-100">{{ $item->category }}</span>
                    </div>
                    @if(!$item->is_available)
                        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[1px] flex items-center justify-center">
                            <span class="bg-white text-slate-900 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest">Offline</span>
                        </div>
                    @endif
                </div>

                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-black text-slate-800 text-sm uppercase tracking-tight truncate">{{ $item->name }}</h4>
                        <span class="font-black text-slate-800 text-sm">Rs. {{ number_format($item->price) }}</span>
                    </div>
                    <p class="text-slate-400 text-[10px] font-medium leading-relaxed mb-6 line-clamp-2">{{ $item->short_description }}</p>
                    
                    <div class="mt-auto flex items-center justify-between border-t border-slate-50 pt-4">
                        <div class="flex items-center gap-1">
                            @for($i = 0; $i < $item->spice_info['count']; $i++)
                                <svg class="w-3 h-3 text-primary" fill="currentColor" viewBox="0 0 20 20"><path d="M14.707 9.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 112 0v7.586l2.293-2.293a1 1 0 011.414 0z"/></svg>
                            @endfor
                        </div>
                        <button wire:click="edit({{ $item->id }})" class="text-[10px] font-black uppercase tracking-widest text-primary hover:underline">Edit Info</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-32 text-center bg-white rounded-[24px] border-2 border-dashed border-slate-100">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-200">
                     <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                </div>
                <h3 class="text-lg font-black text-slate-400 uppercase tracking-tighter">Inventory is Empty</h3>
                <p class="text-xs text-slate-300 font-bold uppercase tracking-widest mt-2">Add your first dish to start serving</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-8">
        {{ $items->links() }}
    </div>

    {{-- Modal Form (Keep existing fields but ensure short_description validation is clear) --}}
    @if($isFormOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-md animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-2xl rounded-[24px] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                    <h3 class="font-black text-slate-800 text-xl tracking-tighter uppercase">{{ $editingId ? 'Refine Dish' : 'Create New Dish' }}</h3>
                    <button wire:click="closeForm" class="text-slate-400 hover:text-slate-800"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M6 18L18 6M6 6l12 12" /></svg></button>
                </div>

                <form wire:submit="save" class="p-8 space-y-6 max-h-[80vh] overflow-y-auto no-scrollbar">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Dish Name</label>
                            <input wire:model="name" type="text" class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm font-bold outline-none focus:ring-4 focus:ring-primary/10 transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Price (NPR)</label>
                            <input wire:model="price" type="number" class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm font-black outline-none focus:ring-4 focus:ring-primary/10">
                        </div>
                    </div>

                    <div class="space-y-1.5" x-data="{ count: @entangle('short_description').live.length || 0 }">
                        <div class="flex justify-between">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Short Summary (Menu Card)</label>
                            <span :class="count > 120 ? 'text-red-500' : 'text-slate-300'" class="text-[9px] font-black" x-text="count + '/120'"></span>
                        </div>
                        <input wire:model.live="short_description" type="text" maxlength="120" placeholder="e.g. Steamed chicken momo with local spices, served with tomato chutney." class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm font-medium outline-none focus:ring-4 focus:ring-primary/10 transition-all">
                        @error('short_description') <p class="text-[9px] text-red-500 font-bold uppercase mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Full Description (Detail Modal)</label>
                        <textarea wire:model="full_description" rows="3" class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-lg text-sm font-medium outline-none focus:ring-4 focus:ring-primary/10 resize-none"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                         <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Category</label>
                            <input wire:model="category" type="text" list="categories-list" class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-lg text-xs font-black uppercase outline-none">
                            <datalist id="categories-list">
                                <option value="Main Course">
                                <option value="Snacks">
                                <option value="Momos">
                                <option value="Biryani">
                                <option value="Beverages">
                            </datalist>
                        </div>
                        <div class="flex items-center gap-4 bg-slate-50 px-5 py-3 rounded-lg border border-slate-100">
                            <span class="text-[10px] font-black text-slate-800 uppercase tracking-widest flex-1">Vegetarian Dish</span>
                            <input type="checkbox" wire:model="is_veg" class="w-5 h-5 rounded-full bg-white accent-green-500 cursor-pointer">
                        </div>
                    </div>

                    <div class="pt-6 flex gap-4">
                        <button type="button" wire:click="closeForm" class="flex-1 py-4 border border-slate-100 text-slate-400 rounded-card text-[11px] font-black uppercase tracking-widest">Cancel</button>
                        <button type="submit" class="flex-[2] py-4 bg-primary text-white rounded-card text-[11px] font-black uppercase tracking-widest shadow-2xl shadow-primary/30">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>