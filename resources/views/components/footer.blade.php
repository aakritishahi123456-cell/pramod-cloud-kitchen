<footer class="bg-white border-t border-slate-100 pt-20 pb-12 mt-24">
    <div class="max-w-7xl mx-auto px-6">
        {{-- Brand & Mock Selectors Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8 mb-16">
            <div class="flex items-center gap-4 group">
                <div class="w-12 h-12 bg-primary rounded-card flex items-center justify-center text-white font-black text-2xl shadow-xl shadow-primary/20">P</div>
                <div>
                    <h1 class="text-2xl font-black leading-none text-slate-800 tracking-tighter uppercase">PRAMOD KITCHEN</h1>
                    <p class="text-[10px] text-accent font-black tracking-[0.2em] uppercase mt-0.5">Birendranagar Hub</p>
                </div>
            </div>

            <div class="flex gap-4">
                {{-- Decorative Selectors for Premium Look --}}
                <div class="flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-[8px] bg-white cursor-default select-none group hover:border-slate-300 transition-colors">
                    <span class="text-lg">🇳🇵</span>
                    <span class="text-xs font-bold text-slate-700 uppercase">Nepal</span>
                    <svg class="w-3 h-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" strokeWidth={3} d="M19 9l-7 7-7-7" /></svg>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-[8px] bg-white cursor-default select-none group hover:border-slate-300 transition-colors">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" strokeWidth={2.5} d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9h18" /></svg>
                    <span class="text-xs font-bold text-slate-700 uppercase">English</span>
                    <svg class="w-3 h-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" strokeWidth={3} d="M19 9l-7 7-7-7" /></svg>
                </div>
            </div>
        </div>

        {{-- Main Footer Links Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-12 mb-20">
            {{-- Column 1: About --}}
            <div>
                <h4 class="text-[11px] font-black uppercase tracking-[0.25em] text-slate-800 mb-6">About Kitchen</h4>
                <nav class="flex flex-col gap-3">
                    <a href="{{ route('our.story') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Who We Are</a>
                    <a href="{{ route('catering') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Catering Services</a>
                    <a href="#" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Kitchen Hygiene</a>
                    <a href="#" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Work With Us</a>
                </nav>
            </div>

            {{-- Column 2: Pramodverse --}}
            <div>
                <h4 class="text-[11px] font-black uppercase tracking-[0.25em] text-slate-800 mb-6">Pramodverse</h4>
                <nav class="flex flex-col gap-3">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Pramod Kitchen</a>
                    <a href="#" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Feeding Surkhet</a>
                    <a href="#" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Student Discounts</a>
                </nav>
            </div>

            {{-- Column 3: For Riders --}}
            <div>
                <h4 class="text-[11px] font-black uppercase tracking-[0.25em] text-slate-800 mb-6">Partnership</h4>
                <nav class="flex flex-col gap-3">
                    <a href="{{ route('become.rider') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Become a Rider</a>
                    <a href="#" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Merchant Login</a>
                </nav>
            </div>

            {{-- Column 4: Learn More --}}
            <div>
                <h4 class="text-[11px] font-black uppercase tracking-[0.25em] text-slate-800 mb-6">Learn More</h4>
                <nav class="flex flex-col gap-3">
                    <a href="{{ route('support') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Help Center</a>
                    <a href="{{ route('payment.faq') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Payment FAQ</a>
                    <a href="{{ route('delivery.info') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Delivery Info</a>
                    <a href="{{ route('track.order') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Track Order</a>
                </nav>
            </div>

            {{-- Column 5: Legal --}}
            <div>
                <h4 class="text-[11px] font-black uppercase tracking-[0.25em] text-slate-800 mb-6">Legal</h4>
                <nav class="flex flex-col gap-3">
                    <a href="{{ route('terms') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Terms of Service</a>
                    <a href="{{ route('privacy') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Privacy Policy</a>
                    <a href="{{ route('refund') }}" class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">Refund Policy</a>
                </nav>
            </div>
        </div>

        {{-- Footer Bottom Bar --}}
        <div class="pt-8 border-t border-slate-100 space-y-6">
            <p class="text-slate-400 text-[10px] leading-relaxed font-medium text-center md:text-left">
                By continuing past this page, you agree to our Terms of Service, Cookie Policy, Privacy Policy and Content Policies. 2024 © Pramod Cloud Kitchen™ Ltd. All rights reserved.
            </p>
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex gap-6">
                    <a href="#" class="text-[10px] font-black text-slate-500 uppercase tracking-widest hover:text-primary transition-colors">Security</a>
                    <a href="#" class="text-[10px] font-black text-slate-500 uppercase tracking-widest hover:text-primary transition-colors">Sitemap</a>
                </div>
                <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Handcrafted in Birendranagar • Surkhet</p>
            </div>
        </div>
    </div>
</footer>