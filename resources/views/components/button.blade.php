@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
])

@php
    $variants = [
        'primary' => 'bg-gold-500 text-navy-900 border border-gold-500 hover:bg-gold-600 hover:border-gold-600 font-semibold',
        'secondary' => 'bg-surface text-navy-900 border border-line hover:bg-bg font-semibold',
        'danger' => 'bg-danger-bg text-danger-text border border-danger-text/20 hover:bg-danger-text hover:text-white font-semibold',
        'ghost' => 'bg-transparent text-muted border border-transparent hover:bg-bg hover:text-navy-900 font-medium',
    ];

    $sizes = [
        'sm' => 'min-h-[44px] sm:min-h-[34px] px-3 py-1.5 text-xs gap-1.5',
        'md' => 'min-h-[44px] sm:min-h-[40px] px-4 py-2 text-sm gap-2',
    ];

    $baseClasses = 'inline-flex items-center justify-center rounded-control transition-colors duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-900 whitespace-nowrap';
    $classes = trim($baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
