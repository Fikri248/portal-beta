@props(['status', 'label' => null])
@php
$dotColor = [
    'draft' => 'bg-amber-500',
    'final' => 'bg-emerald-500',
    'active' => 'bg-emerald-500',
    'inactive' => 'bg-slate-400',
    'archived' => 'bg-slate-400',
][$status] ?? 'bg-slate-400';

$styles = [
    'draft' => 'bg-amber-50/90 text-amber-800 ring-1 ring-inset ring-amber-200/80',
    'final' => 'bg-emerald-50/90 text-emerald-800 ring-1 ring-inset ring-emerald-200/80',
    'active' => 'bg-emerald-50/90 text-emerald-800 ring-1 ring-inset ring-emerald-200/80',
    'inactive' => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200',
    'archived' => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200',
][$status] ?? 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold '.$styles]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dotColor }}"></span>
    <span>{{ $label ?? ucfirst($status) }}</span>
</span>
