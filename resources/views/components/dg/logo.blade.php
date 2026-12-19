@props([
    'theme' => 'dark', // 'dark' | 'light'
    'size' => 'md',    // 'sm' | 'md' | 'lg'
])

@php
    $appName = config('datagw.app_name', 'Data Gw');
    $logoUrl = config('datagw.app_logo_url');
    $textColor = $theme === 'dark' ? 'text-white' : 'text-slate-900';
    $accentColor = $theme === 'dark' ? 'text-emerald-400' : 'text-emerald-600';
    $boxSize = match ($size) {
        'sm' => 'h-7 w-7',
        'lg' => 'h-10 w-10',
        default => 'h-8 w-8',
    };
    $textSize = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-xl',
        default => 'text-lg',
    };
    $gradId = 'dgMark_' . uniqid();
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    @if($logoUrl)
        <img src="{{ $logoUrl }}" alt="{{ $appName }}" class="{{ $boxSize }} rounded-lg object-contain">
    @else
        <img src="{{ asset('images/brand/icon.jpg') }}" alt="{{ $appName }}" class="{{ $boxSize }} rounded-lg object-cover ring-1 ring-emerald-500/35 shadow-sm">
    @endif
    <span class="{{ $textSize }} font-extrabold tracking-tight {{ $textColor }}">
        @if($appName === 'Data Gw')
            Data <span class="{{ $accentColor }}">Gw</span>
        @else
            {{ $appName }}
        @endif
    </span>
</span>
