@props(['variant' => 'primary', 'type' => 'button'])
@php
$classes = [
    'primary' => 'bg-bnn-600 text-white hover:bg-bnn-700 focus:ring-bnn-400',
    'secondary' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus:ring-slate-400',
    'ghost' => 'text-slate-600 hover:bg-slate-50 hover:text-slate-800 focus:ring-slate-400',
    'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-400',
][$variant] ?? 'bg-bnn-600 text-white hover:bg-bnn-700 focus:ring-bnn-400';

$inlineStyles = [
    'primary' => 'background-color: #0984E2; color: #ffffff;',
    'secondary' => 'border: 1px solid #cbd5e1; background-color: #ffffff; color: #334155;',
    'ghost' => '',
    'danger' => 'background-color: #dc2626; color: #ffffff;',
][$variant] ?? 'background-color: #0984E2; color: #ffffff;';
@endphp
<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex h-10 items-center justify-center gap-2 rounded-lg px-4 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 '.$classes, 'style' => $inlineStyles]) }}>{{ $slot }}</button>
