@props(['compact' => false, 'dark' => false])
<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <div class="relative shrink-0">
        <img src="{{ asset('images/logo-bnn.png') }}" alt="Logo BNN" class="h-10 w-10 shrink-0 rounded-full object-cover shadow-sm ring-2 {{ $dark ? 'ring-slate-700' : 'ring-slate-200' }} {{ $compact ? 'h-9 w-9' : '' }}">
    </div>
    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
            <span class="text-sm font-extrabold tracking-tight {{ $dark ? 'text-white' : 'text-slate-900' }}">Portal TAT</span>
            <span class="inline-flex items-center rounded px-1.5 py-0.5 text-[10px] font-bold {{ $dark ? 'bg-amber-400 text-slate-950' : 'bg-bnn-500 text-white' }}">
                BNN
            </span>
        </div>
        @unless($compact)
            <p class="text-[11px] font-medium leading-none mt-1.5 {{ $dark ? 'text-slate-400' : 'text-slate-500' }}">BNNP Jawa Timur</p>
        @endunless
    </div>
</div>
