@props(['id', 'title', 'description' => null, 'type' => 'bar', 'labels' => [], 'datasets' => [], 'height' => 'h-72'])

@php
    $payload = ['type' => $type, 'labels' => array_values($labels), 'datasets' => array_values($datasets)];
@endphp

<section class="rounded-xl border border-slate-200 bg-white" data-dashboard-chart style="border: 1px solid #e2e8f0; border-radius: 0.75rem; background: #ffffff;">
    <div class="border-b border-slate-100 px-5 py-4" style="border-bottom: 1px solid #f1f5f9;">
        <div>
            <h3 class="text-base font-semibold text-slate-900" style="font-weight: 600; color: #0f172a;">{{ $title }}</h3>
            @if($description)<p class="mt-1 text-sm text-slate-500" style="line-height: 1.5;">{{ $description }}</p>@endif
        </div>
    </div>
    <div class="px-5 py-5 sm:px-6">
        @if(collect($datasets)->flatMap(fn ($dataset) => $dataset['data'] ?? [])->sum() > 0)
            <div class="{{ $height }} relative">
                <canvas id="{{ $id }}" data-chart-payload='@json($payload)' class="h-full w-full" role="img" aria-label="{{ $title }}"></canvas>
            </div>
            <div data-chart-legend class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-600"></div>
        @else
            <div class="flex {{ $height }} items-center justify-center rounded-lg border border-dashed border-slate-200 bg-slate-50/60 px-4 text-center">
                <p class="max-w-sm text-sm text-slate-500" style="line-height: 1.6;">Belum ada data untuk grafik ini. Grafik akan terisi setelah register dicatat.</p>
            </div>
        @endif
    </div>
</section>
