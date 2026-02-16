<div class="space-y-12 animate-in fade-in duration-700 pb-24 relative">
    <x-hero />

    {{-- Filter/Search bar --}}
    <div class="sticky top-[72px] z-40 bg-surface/95 backdrop-blur-xl py-6 border-b border-slate-200/40 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-6">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-300 group-focus-within:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Hungry for something specific?" class="w-full pl-14 pr-6 py-4 bg-white border border-slate-200 rounded-[20px] text-sm font-medium focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition-all shadow-sm">
            </div>
            <div class="md:w-64 relative">
                 <select wire:model.live="activeCategory" class="w-full pl-6 pr-12 py-4 bg-white border border-slate-200 rounded-[20px] text-[11px] font-black uppercase tracking-widest text-slate-800 focus:ring-4 focus:ring-primary/10 focus:border-primary outline-none transition-all shadow-sm appearance-none cursor-pointer">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat === 'All' ? 'Everything' : $cat }}</option>
                    @endforeach
                 </select>
                 <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" /></svg>
                 </div>
            </div>
        </div>
    </div>

    {{-- Grouped Listing --}}
    <div class="max-w-7xl mx-auto px-6 space-y-20">
        @forelse($groupedItems as $category => $items)
            <section class="space-y-8">
                <div class="flex items-center gap-4">
                    <div class="h-1 w-12 bg-primary rounded-full"></div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">{{ $category }}</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
                    @foreach($items as $item)
                        <div class="bg-white rounded-[24px] overflow-hidden shadow-sm border border-slate-100 flex flex-col group hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                            <div class="aspect-[4/3] overflow-hidden relative bg-slate-100 cursor-pointer" wire:click="selectItem({{ $item->id }})">
                                <img src="{{ $item->thumbnail_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover transition-all duration-1000 group-hover:scale-110" />
                                
                                {{-- Offer Badge --}}
                                @if($item->currentOffer)
                                    <div class="absolute top-4 left-4 z-10 bg-primary text-white px-3 py-1 rounded font-black text-[9px] uppercase tracking-widest shadow-xl">
                                        {{ $item->currentOffer->discount_type === 'percent' ? $item->currentOffer->discount_value.'%' : 'Rs. '.$item->currentOffer->discount_value }} OFF
                                    </div>
                                @endif

                                <div class="absolute @if($item->currentOffer) top-12 @else top-4 @endif left-4 flex gap-2">
                                    @if($item->is_veg)
                                        <span class="bg-white/90 backdrop-blur-md p-2 rounded-full shadow-sm border border-green-100">
                                            <div class="w-2.5 h-2.5 rounded-full bg-green-500 ring-2 ring-green-100"></div>
                                        </span>
                                    @endif
                                </div>

                                {{-- Floating Rating Badge --}}
                                @if($item->reviews_avg_rating > 0)
                                    <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur-md px-2.5 py-1 rounded-lg flex items-center gap-1.5 shadow-sm border border-slate-100">
                                        <svg class="w-3 h-3 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="text-[10px] font-black text-slate-800">{{ number_format($item->reviews_avg_rating, 1) }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="p-8 flex-1 flex flex-col">
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="font-black text-slate-800 text-lg uppercase tracking-tight group-hover:text-primary transition-colors cursor-pointer" wire:click="selectItem({{ $item->id }})">{{ $item->name }}</h3>
                                    <div class="text-right">
                                        @if($item->currentOffer)
                                            <span class="text-[10px] font-bold text-slate-400 line-through block leading-none">Rs. {{ number_format($item->price) }}</span>
                                        @endif
                                        <span class="font-black text-slate-900 text-base">Rs. {{ number_format($item->effective_price) }}</span>
                                    </div>
                                </div>
                                <p class="text-slate-400 text-[11px] font-medium leading-relaxed mb-8 flex-1 line-clamp-2">
                                    {{ $item->short_description }}
                                </p>
                                
                                <div class="flex gap-3">
                                     <button wire:click="selectItem({{ $item->id }})" class="flex-1 py-3.5 bg-slate-50 text-slate-500 rounded-[14px] font-black text-[9px] uppercase tracking-widest hover:bg-slate-100 transition-all">Details</button>
                                     <button wire:click="addToCart({{ $item->id }})" class="flex-[2] py-3.5 bg-secondary text-slate-800 rounded-[14px] font-black text-[9px] uppercase tracking-[0.2em] shadow-lg shadow-secondary/10 hover:brightness-95 transition-all">Add to Basket</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="py-32 text-center bg-white rounded-[40px] border-2 border-dashed border-slate-100">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-200">
                     <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                </div>
                <h3 class="text-xl font-black text-slate-800 tracking-tighter uppercase">No dishes found</h3>
                <p class="text-sm text-slate-400 font-bold uppercase mt-2">Try clearing your filters or search terms</p>
            </div>
        @endforelse
    </div>

    {{-- Detail Modal with Reviews --}}
    @if($selectedItem)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-10 bg-slate-900/60 backdrop-blur-md animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-5xl rounded-[32px] shadow-2xl overflow-hidden flex flex-col lg:flex-row animate-in zoom-in-95 duration-300 relative border border-white/20 h-[90vh]">
                <button wire:click="closeDetail" class="absolute top-6 right-6 z-50 bg-white/80 backdrop-blur-md p-2 rounded-full text-slate-400 hover:text-slate-800 transition-all shadow-sm">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="lg:w-[45%] relative bg-slate-100 overflow-hidden">
                    <img src="{{ $selectedItem->image_url }}" class="w-full h-full object-cover">
                    
                    {{-- Detail Modal Offer Badge --}}
                    @if($selectedItem->currentOffer)
                        <div class="absolute top-8 right-16 bg-primary text-white px-5 py-2 rounded-full font-black text-xs uppercase tracking-widest shadow-2xl animate-bounce">
                            Save Rs. {{ number_format($selectedItem->price - $selectedItem->effective_price) }}
                        </div>
                    @endif

                    @if($selectedItem->avg_rating > 0)
                        <div class="absolute top-8 left-8 bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-xl flex items-center gap-3">
                             <h4 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $selectedItem->avg_rating }}</h4>
                             <div>
                                <div class="flex text-yellow-400">
                                    @for($i=1; $i<=5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i <= round($selectedItem->avg_rating) ? 'fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mt-0.5">{{ $selectedItem->review_count }} Foodies Rated</p>
                             </div>
                        </div>
                    @endif
                </div>

                <div class="lg:w-[55%] flex flex-col min-h-0 bg-white">
                    <div class="p-8 lg:p-12 flex-1 overflow-y-auto no-scrollbar space-y-10">
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <span class="bg-primary/10 text-primary px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">{{ $selectedItem->category }}</span>
                                @if($selectedItem->is_veg)
                                    <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2 border border-green-100">
                                        <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div> Pure Veg
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-3xl md:text-4xl font-black text-slate-800 tracking-tighter leading-none">{{ $selectedItem->name }}</h2>
                            <p class="text-slate-500 font-medium leading-relaxed mt-4">{{ $selectedItem->full_description }}</p>
                        </div>

                        {{-- Reviews List Section --}}
                        <div class="space-y-6 pt-10 border-t border-slate-50">
                            <h4 class="text-[11px] font-black text-slate-800 uppercase tracking-[0.2em]">Customer Stories</h4>
                            
                            @forelse($selectedItem->reviews as $review)
                                <div class="bg-slate-50 p-6 rounded-2xl space-y-3">
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-[10px] font-black text-slate-400 border border-slate-100 uppercase">{{ substr($review->user->name, 0, 1) }}</div>
                                            <p class="text-[11px] font-black text-slate-800 uppercase">{{ $review->user->name }}</p>
                                        </div>
                                        <div class="flex text-yellow-400">
                                            @for($i=1; $i<=5; $i++)
                                                <svg class="w-2.5 h-2.5 {{ $i <= $review->rating ? 'fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>
                                    </div>
                                    @if($review->comment)
                                        <p class="text-sm text-slate-500 font-medium italic">"{{ $review->comment }}"</p>
                                    @endif
                                    <p class="text-[8px] font-black text-slate-300 uppercase tracking-widest">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="text-center py-10">
                                    <p class="text-[10px] font-bold text-slate-300 uppercase tracking-widest">No reviews yet. Be the first to try!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="p-8 border-t border-slate-50 flex items-center justify-between gap-6 bg-slate-50/30">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Final Price</p>
                            <div class="flex items-baseline gap-2">
                                <h3 class="text-2xl font-black text-slate-800 tracking-tighter">Rs. {{ number_format($selectedItem->effective_price) }}</h3>
                                @if($selectedItem->currentOffer)
                                    <span class="text-xs font-bold text-slate-400 line-through">Rs. {{ number_format($selectedItem->price) }}</span>
                                @endif
                            </div>
                        </div>
                        <button wire:click="addToCart({{ $selectedItem->id }})" class="flex-1 bg-primary text-white py-5 rounded-[18px] font-black text-xs uppercase tracking-[0.2em] shadow-2xl shadow-primary/30 hover:scale-[1.02] active:scale-95 transition-all">Add to Basket</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>