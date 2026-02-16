<div 
    x-data="{ 
        visible: @entangle('show'), 
        type: @entangle('type'),
        message: @entangle('message') 
    }"
    x-show="visible"
    x-init="$watch('visible', value => { if (value) setTimeout(() => visible = false, 4000) })"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-4"
    class="fixed bottom-8 left-1/2 -translate-x-1/2 z-[200] w-full max-w-sm px-4"
    style="display: none;"
>
    <div 
        :class="{
            'bg-slate-800 text-white': type === 'success',
            'bg-red-500 text-white': type === 'error',
            'bg-primary text-white': type === 'info'
        }"
        class="rounded-[12px] p-4 shadow-2xl flex items-center gap-3 border border-white/10"
    >
        <template x-if="type === 'success'">
            <svg class="w-5 h-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
        </template>
        <template x-if="type === 'error'">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
        </template>

        <p class="text-[11px] font-black uppercase tracking-widest" x-text="message"></p>
        
        <button @click="visible = false" class="ml-auto opacity-50 hover:opacity-100 transition-opacity">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </div>
</div>
