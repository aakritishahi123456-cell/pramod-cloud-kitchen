@props(['class' => ''])

<aside class="{{ $class }} w-64 bg-white border-r border-slate-200 flex-col sticky top-0 h-screen z-40">
    <div class="p-6 border-b border-slate-50">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center text-white font-black">P</div>
            <div>
                <h1 class="text-sm font-black tracking-tighter uppercase">Pramod Admin</h1>
                <p class="text-[8px] font-bold text-accent uppercase tracking-widest">Birendranagar Hub</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto p-4 space-y-1 no-scrollbar">
        <x-admin.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" icon="dashboard">Dashboard</x-admin.nav-link>
        <x-admin.nav-link href="{{ route('admin.menu') }}" :active="request()->routeIs('admin.menu')" icon="menu">Manage Menu</x-admin.nav-link>
        <x-admin.nav-link href="#" icon="orders">Live Orders</x-admin.nav-link>
        <x-admin.nav-link href="#" icon="riders">Fleet Monitor</x-admin.nav-link>
        <x-admin.nav-link href="#" icon="pages">Pages</x-admin.nav-link>
        <x-admin.nav-link href="#" icon="analytics">Analytics</x-admin.nav-link>
        
        <div class="pt-4 pb-2">
            <p class="px-4 text-[9px] font-black text-slate-300 uppercase tracking-[0.2em]">System</p>
        </div>
        <x-admin.nav-link href="#" icon="settings">Settings</x-admin.nav-link>
    </nav>

    <div class="p-4 border-t border-slate-50">
        <form method="POST" action="/logout">
            @csrf
            <button class="w-full flex items-center gap-3 px-4 py-3 text-xs font-black text-red-400 uppercase tracking-widest hover:bg-red-50 rounded-card transition-all">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>