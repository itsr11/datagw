@props([
    'status' => 'active', // 'active' | 'warning' | 'revoked' | 'locked' | 'expired' | 'exhausted' | 'ephemeral'
    'dot' => true,
])

@php
    $styles = match ($status) {
        'active', 'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'warning', 'ephemeral' => 'bg-amber-50 text-amber-700 border-amber-200',
        'revoked', 'locked', 'danger' => 'bg-rose-50 text-rose-700 border-rose-200',
        'expired', 'exhausted', 'neutral' => 'bg-slate-100 text-slate-600 border-slate-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $dotColor = match ($status) {
        'active', 'verified' => 'bg-emerald-500',
        'warning', 'ephemeral' => 'bg-amber-500',
        'revoked', 'locked', 'danger' => 'bg-rose-500',
        default => 'bg-slate-400',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium border font-mono {$styles}"]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
    @endif
    {{ $slot }}
</span>
