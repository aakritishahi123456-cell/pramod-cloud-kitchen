@props(['label', 'value', 'trend' => null, 'trendType' => 'up'])

<div class="bg-white p-8 rounded-card border border-slate-100 shadow-sm group hover:shadow-md transition-all">
    <div class="flex justify-between items-start mb-4">
        <p class="text-[10px] font-black text-accent uppercase tracking-[0.2em] group-hover:text-primary transition-colors">{{ $label }}</p>
        @if($trend)
            <span @class([
                'text-[9px] font-black px-2 py-0.5 rounded-full',
                'bg-green-50 text-green-600' => $trendType === 'up',
                'bg-red-50 text-red-600' => $trendType === 'down',
            ])>
                {{ $trend }}
            </span>
        @endif
    </div>
    <h3 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $value }}</h3>
</div>