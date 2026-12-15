@props([
    'variant' => 'success',
    'message' => null,
    'duration' => 5000,
])

@php
    $styles = [
        'success' => 'bg-surface border-line border-l-4 border-l-success-text text-ink',
        'error' => 'bg-surface border-line border-l-4 border-l-danger-text text-ink',
        'warning' => 'bg-surface border-line border-l-4 border-l-warning-text text-ink',
        'info' => 'bg-surface border-line border-l-4 border-l-info-text text-ink',
    ];
@endphp

@if ($message || $slot->isNotEmpty())
    <div
        data-ui-toast
        data-toast-duration="{{ $duration }}"
        role="{{ $variant === 'error' ? 'alert' : 'status' }}"
        aria-live="{{ $variant === 'error' ? 'assertive' : 'polite' }}"
        {{ $attributes->merge(['class' => 'fixed bottom-5 right-5 z-50 w-[min(24rem,calc(100vw-2.5rem))] p-4 rounded-card border shadow-floating flex items-start gap-3 transition-opacity duration-150 ' . ($styles[$variant] ?? $styles['success'])]) }}
    >
        <span class="mt-0.5 shrink-0" aria-hidden="true">
            @if ($variant === 'error')
                <svg class="w-4 h-4 text-danger-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            @elseif ($variant === 'warning')
                <svg class="w-4 h-4 text-warning-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
            @else
                <svg class="w-4 h-4 text-success-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            @endif
        </span>

        <div class="flex-1 text-sm font-medium min-w-0">
            {{ $message ?? $slot }}
        </div>

        <button
            type="button"
            data-ui-toast-close
            class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] -my-1.5 -mr-1.5 flex items-center justify-center rounded-control text-muted hover:bg-bg hover:text-navy-900 transition-colors cursor-pointer shrink-0"
            aria-label="Tutup notifikasi"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
            </svg>
        </button>
    </div>
@endif
