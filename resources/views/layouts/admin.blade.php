<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Hub' }} | Pramod Kitchen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF9760',
                        secondary: '#BCD9A2',
                        accent: '#ACBAC4',
                        surface: '#F2F5F2'
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    borderRadius: { 'card': '12px' }
                }
            }
        }
    </script>
    <style>
        body { background-color: #F2F5F2; -webkit-font-smoothing: antialiased; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [v-cloak] { display: none; }
    </style>
    @livewireStyles
</head>
<body class="font-sans text-slate-800 antialiased selection:bg-primary/20 selection:text-primary">
    <div class="flex min-h-screen">
        {{-- Desktop Sidebar --}}
        <aside class="hidden lg:flex w-72 bg-white border-r border-slate-200 flex-col sticky top-0 h-screen z-40">
            <div class="p-8 border-b border-slate-50">
                <div class="flex items-center gap-4 group">
                    <div class="w-10 h-10 bg-primary rounded-[12px] flex items-center justify-center text-white font-black text-xl shadow-xl shadow-primary/20">P</div>
                    <div>
                        <h1 class="text-base font-black tracking-tighter uppercase leading-none">Pramod Admin</h1>
                        <p class="text-[9px] font-bold text-accent uppercase tracking-widest mt-1">Birendranagar Hub</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto p-6 space-y-2 no-scrollbar">
                <x-admin.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" icon="dashboard">Overview</x-admin.nav-link>
                <x-admin.nav-link href="{{ route('admin.menu') }}" :active="request()->routeIs('admin.menu')" icon="menu">Menu Inventory</x-admin.nav-link>
                <x-admin.nav-link href="{{ route('admin.orders') }}" :active="request()->routeIs('admin.orders')" icon="orders">Order Hub</x-admin.nav-link>
                <x-admin.nav-link href="{{ route('admin.offers') }}" :active="request()->routeIs('admin.offers')" icon="offers">Hot Deals</x-admin.nav-link>
                
                <div class="pt-8 pb-4">
                    <p class="px-4 text-[10px] font-black text-slate-300 uppercase tracking-[0.3em]">Configuration</p>
                </div>
                <x-admin.nav-link href="{{ route('admin.kitchen') }}" :active="request()->routeIs('admin.kitchen')" icon="kitchen">Hub Settings</x-admin.nav-link>
                <x-admin.nav-link href="#" icon="settings">System Logs</x-admin.nav-link>
            </nav>

            <div class="p-6 border-t border-slate-50 bg-slate-50/50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full flex items-center gap-3 px-5 py-4 text-[11px] font-black text-red-400 uppercase tracking-widest hover:bg-red-50 hover:text-red-600 rounded-[14px] transition-all">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Page Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top Navigation Bar --}}
            <header class="bg-white/80 backdrop-blur-xl sticky top-0 z-30 border-b border-slate-100 px-6 md:px-10 py-5 flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <button class="lg:hidden p-3 text-slate-400 bg-slate-50 rounded-[12px]">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" strokeWidth="2.5" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                    <div class="hidden sm:block">
                        <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.25em]">
                            {{ now()->format('l, d F Y') }}
                        </h2>
                    </div>
                </div>

                <div class="flex items-center gap-8">
                    <button class="relative p-3 text-slate-400 hover:text-primary transition-all bg-slate-50 rounded-[12px] group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" strokeWidth={2.5} d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white shadow-sm"></span>
                    </button>

                    <div class="flex items-center gap-4 pl-8 border-l border-slate-100">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-black text-slate-800 uppercase tracking-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[9px] font-bold text-accent uppercase tracking-widest mt-1">Main Hub Administrator</p>
                        </div>
                        <div class="w-11 h-11 rounded-[12px] bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 font-black shadow-inner">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6 md:p-12 pb-24 lg:pb-12">
                {{ $slot }}
            </main>
        </div>

        {{-- Mobile Nav Placeholder --}}
        <x-admin.mobile-nav class="lg:hidden" />
    </div>

    @livewire('notification-toast')
    @livewireScripts
</body>
</html>