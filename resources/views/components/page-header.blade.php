@props(['title', 'description' => null])
<div {{ $attributes->merge(['class' => 'mb-6 pb-2']) }}>
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0 flex-1">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ $title }}</h1>
            @if($description)
                <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-slate-500">{{ $description }}</p>
            @endif
        </div>
        @isset($actions)
            <div class="flex shrink-0 flex-wrap items-center justify-end gap-2.5 self-end sm:ml-auto sm:self-auto sm:flex-nowrap">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
