@props([
    'variant' => 'primary', // 'primary' | 'dark' | 'secondary' | 'glass' | 'danger' | 'ghost'
    'size' => 'md',         // 'sm' | 'md' | 'lg'
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold rounded-xl transition-all duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer';

    $sizes = match ($size) {
        'sm' => 'text-xs px-3 py-2',
        'lg' => 'text-sm px-6 py-3.5',
        default => 'text-sm px-4 py-2.5',
    };

    $variants = match ($variant) {
        'primary' => 'bg-emerald-500 hover:bg-emerald-400 text-slate-950 shadow-sm shadow-emerald-500/20',
        'dark' => 'bg-slate-900 hover:bg-slate-800 text-white shadow-sm',
        'secondary' => 'bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 shadow-xs',
        'glass' => 'bg-white/5 hover:bg-white/10 text-slate-100 border border-white/15 backdrop-blur-md',
        'danger' => 'bg-rose-600 hover:bg-rose-500 text-white shadow-sm',
        'ghost' => 'text-slate-600 hover:text-slate-900 hover:bg-slate-100',
        default => 'bg-emerald-500 hover:bg-emerald-400 text-slate-950',
    };

    $classes = "{$base} {$sizes} {$variants}";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
