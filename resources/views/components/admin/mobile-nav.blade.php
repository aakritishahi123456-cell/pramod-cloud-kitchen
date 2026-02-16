@props(['class' => ''])

<nav class="{{ $class }} fixed bottom-0 left-0 right-0 bg-white border-t border-slate-100 flex items-center justify-around px-4 py-3 z-50 shadow-[0_-4px_20px_rgba(0,0,0,0.03)]">
    <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-1 group">
        <div @class(['p-2 rounded-xl transition-all', 'bg-primary/10 text-primary' => request()->routeIs('admin.dashboard'), 'text-slate-400' => !request()->routeIs('admin.dashboard')])>
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
        </div>
        <span class="text-[8px] font-black uppercase tracking-widest text-slate-500">Home</span>
    </a>
    <a href="{{ route('admin.menu') }}" class="flex flex-col items-center gap-1 group">
        <div @class(['p-2 rounded-xl transition-all', 'bg-primary/10 text-primary' => request()->routeIs('admin.menu'), 'text-slate-400' => !request()->routeIs('admin.menu')])>
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
        </div>
        <span class="text-[8px] font-black uppercase tracking-widest text-slate-500">Menu</span>
    </a>
    <a href="#" class="flex flex-col items-center gap-1 group">
        <div class="p-2 rounded-xl text-slate-400">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
        </div>
        <span class="text-[8px] font-black uppercase tracking-widest text-slate-500">Orders</span>
    </a>
    <a href="#" class="flex flex-col items-center gap-1 group">
        <div class="p-2 rounded-xl text-slate-400">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" /></svg>
        </div>
        <span class="text-[8px] font-black uppercase tracking-widest text-slate-500">More</span>
    </a>
</nav>