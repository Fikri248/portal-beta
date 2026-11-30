@props(['title' => null, 'description' => null])
<section {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white shadow-xs transition-colors']) }}>
    @if($title || $description)
        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
            @if($title)<h2 class="text-sm font-bold tracking-tight text-slate-900 sm:text-base">{{ $title }}</h2>@endif
            @if($description)<p class="mt-0.5 text-xs text-slate-500 leading-relaxed">{{ $description }}</p>@endif
        </div>
        <div class="px-5 py-5 sm:px-6">{{ $slot }}</div>
    @else
        <div class="px-5 py-5 sm:px-6">{{ $slot }}</div>
    @endif
</section>
