@props([
    'variant' => 'light', // 'light' | 'glass'
    'padding' => 'p-6',
])

@php
    $classes = $variant === 'glass'
        ? "dg-glass rounded-2xl {$padding}"
        : "bg-white rounded-2xl border border-slate-200 shadow-xs {$padding}";
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
