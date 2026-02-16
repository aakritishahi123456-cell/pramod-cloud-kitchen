@props(['title', 'action' => null])

<div class="bg-white rounded-card border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-8 py-5 border-b border-slate-50 flex justify-between items-center bg-slate-50/20">
        <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-800">{{ $title }}</h4>
        @if($action)
            {{ $action }}
        @endif
    </div>
    <div class="overflow-x-auto no-scrollbar">
        {{ $slot }}
    </div>
</div>