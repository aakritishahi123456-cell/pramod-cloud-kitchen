<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Pramod Kitchen | Fresh Food Delivery in Birendranagar' }}</title>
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
                    borderRadius: { 'card': '12px' },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 2s infinite',
                        'float-fast': 'float 4s ease-in-out 1s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #F2F5F2; -webkit-font-smoothing: antialiased; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .hero-mesh {
            background-image: radial-gradient(#BCD9A2 0.5px, transparent 0.5px);
            background-size: 24px 24px;
        }
    </style>
    @livewireStyles
</head>
<body class="font-sans text-slate-800 antialiased selection:bg-primary/20 selection:text-primary">
    
    {{-- Main Navbar (Simplified for Hyperlocal Vibe) --}}
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-100 px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-primary rounded-card flex items-center justify-center text-white font-black text-xl shadow-md shadow-primary/20 group-hover:scale-105 transition-transform">P</div>
                <div>
                    <h1 class="text-xl font-black leading-none text-slate-800 tracking-tighter">PRAMOD KITCHEN</h1>
                    <p class="text-[9px] text-accent font-black tracking-[0.2em] uppercase mt-0.5">Birendranagar Hub</p>
                </div>
            </a>

            <div class="flex items-center gap-6">
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-[11px] font-black uppercase tracking-widest text-slate-800 hover:text-primary transition-colors">Order Now</a>
                    <a href="{{ route('our.story') }}" class="text-[11px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-800 transition-colors">Our Story</a>
                    <a href="{{ route('catering') }}" class="text-[11px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-800 transition-colors">Catering</a>
                </div>
                <div class="flex items-center gap-4 pl-8 border-l border-slate-100">
                    @auth
                        <a href="{{ route('customer.orders') }}" class="bg-slate-50 text-slate-700 px-5 py-2.5 rounded-card text-[10px] font-black uppercase tracking-widest hover:bg-slate-100 transition-all border border-slate-200">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="bg-slate-800 text-white px-6 py-3 rounded-card text-[10px] font-black uppercase tracking-widest shadow-lg shadow-slate-800/20 hover:brightness-110 transition-all">Sign In</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Main Content Slot --}}
    <main class="max-w-7xl mx-auto min-h-screen py-8">
        {{ $slot }}
    </main>

    {{-- Global Footer Component --}}
    <x-footer />

    {{-- Notification Component --}}
    @livewire('notification-toast')
    
    @livewireScripts
</body>
</html>