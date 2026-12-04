@props(['type' => 'info', 'dismissible' => false, 'timeout' => 5000])
@php($styles=[
    'success'=>'border-emerald-200 bg-emerald-50 text-emerald-800',
    'error'=>'border-red-200 bg-red-50 text-red-800',
    'warning'=>'border-amber-200 bg-amber-50 text-amber-800',
    'info'=>'border-bnn-200 bg-bnn-50 text-bnn-800'
][$type] ?? 'border-slate-200 bg-slate-50 text-slate-800')
<div {{ $attributes->merge(['class' => 'rounded-xl border px-4 py-3 text-sm transition-colors '.$styles]) }} role="alert" @if($dismissible) data-dismissible-alert data-alert-timeout="{{ $timeout }}" @endif>
    @if($dismissible)
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1">{{ $slot }}</div>
            <button type="button" data-alert-close hidden aria-label="Tutup notifikasi" class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md hover:bg-black/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" /></svg>
            </button>
        </div>
    @else
        {{ $slot }}
    @endif
</div>
