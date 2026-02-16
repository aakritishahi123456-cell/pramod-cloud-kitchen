<x-app-layout>
    <div class="max-w-4xl mx-auto py-12 px-6 animate-in fade-in duration-700">
        <div class="text-center mb-12 space-y-4">
            <h1 class="text-5xl font-black text-slate-800 tracking-tighter uppercase">Delivery Info</h1>
            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-[0.3em]">Getting Food to You Fast</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white p-8 rounded-[24px] border border-slate-100 shadow-sm space-y-4">
                <div class="w-10 h-10 bg-primary/10 text-primary rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="text-lg font-black text-slate-800 uppercase">Delivery Times</h3>
                <p class="text-sm text-slate-500 font-medium leading-relaxed">
                    Most orders reach Birendranagar doorsteps in 30-45 minutes. Peak hours (12 PM - 2 PM) may take slightly longer.
                </p>
            </div>
            <div class="bg-white p-8 rounded-[24px] border border-slate-100 shadow-sm space-y-4">
                <div class="w-10 h-10 bg-secondary/20 text-secondary-800 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                </div>
                <h3 class="text-lg font-black text-slate-800 uppercase">Coverage</h3>
                <p class="text-sm text-slate-500 font-medium leading-relaxed">
                    We serve all major areas including MWU Campus, Birendranagar-12, Airport, and the main market area.
                </p>
            </div>
        </div>

        <div class="bg-white p-10 rounded-[28px] border border-slate-100 shadow-2xl shadow-slate-200/50 space-y-8">
            <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Local Delivery Guidelines</h2>
            <p class="text-slate-500 leading-relaxed font-medium">
                Our riders use bikes to navigate the streets of Surkhet. To ensure a smooth delivery:
            </p>
            <ul class="space-y-4">
                <li class="flex items-start gap-3">
                    <div class="mt-1.5 w-1.5 h-1.5 rounded-full bg-primary flex-shrink-0"></div>
                    <span class="text-sm text-slate-600 font-bold">Stay reachable on your phone after ordering.</span>
                </li>
                <li class="flex items-start gap-3">
                    <div class="mt-1.5 w-1.5 h-1.5 rounded-full bg-primary flex-shrink-0"></div>
                    <span class="text-sm text-slate-600 font-bold">Meet riders at the main gate for campus hostels.</span>
                </li>
                <li class="flex items-start gap-3">
                    <div class="mt-1.5 w-1.5 h-1.5 rounded-full bg-primary flex-shrink-0"></div>
                    <span class="text-sm text-slate-600 font-bold">Have exact change ready for COD payments.</span>
                </li>
            </ul>
        </div>
    </div>
</x-app-layout>