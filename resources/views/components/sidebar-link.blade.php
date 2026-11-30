@props(['active' => false, 'href' => '#', 'disabled' => false])
<a href="{{ $disabled ? '#' : $href }}"
   @if($disabled) aria-disabled="true" tabindex="-1" @endif
   class="group relative flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition-all duration-150 {{ $disabled ? 'cursor-not-allowed opacity-40 text-slate-500' : ($active ? 'text-white font-bold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10') }}"
   style="display: flex; align-items: center; gap: 0.75rem; border-radius: 0.75rem; padding: 0.625rem 0.875rem; text-decoration: none; {{ $active ? 'background-color: #0984E2; color: #ffffff;' : '' }}">
    @if($active)
        <span class="absolute left-0 top-1.5 bottom-1.5 w-1 rounded-r-full" style="background-color: #fccf00; position: absolute; left: 0; top: 6px; bottom: 6px; width: 4px; border-top-right-radius: 9999px; border-bottom-right-radius: 9999px;"></span>
    @endif
    <span class="flex h-5 w-5 shrink-0 items-center justify-center transition-colors {{ $active ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" style="display: flex; width: 1.25rem; height: 1.25rem; flex-shrink: 0; align-items: center; justify-content: center;">
        {{ $icon }}
    </span>
    <span class="truncate font-semibold" style="font-weight: 600; font-size: 13px;">{{ $slot }}</span>
</a>
