@props([
    'label',
    'value' => '—',
])

<div {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-card p-5 flex items-start justify-between gap-3']) }}>
    <div class="min-w-0">
        <p class="text-xs font-medium text-muted">{{ $label }}</p>
        <p class="mt-1.5 text-2xl font-bold text-navy-900 tabular-nums">{{ $value }}</p>
        @isset($meta)
            <div class="mt-1.5 text-xs text-muted">{{ $meta }}</div>
        @endisset
    </div>

    @isset($icon)
        <span class="w-10 h-10 rounded-control bg-bg border border-line text-navy-900 flex items-center justify-center shrink-0" aria-hidden="true">
            {{ $icon }}
        </span>
    @endisset
</div>
