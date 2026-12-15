@props([
    'id',
    'title',
    'subtitle' => null,
    'maxWidth' => 'max-w-lg',
    'openOnLoad' => false,
])

@php
    $titleId = $id . 'Title';
@endphp

<div
    id="{{ $id }}"
    data-ui-modal
    data-open-on-load="{{ $openOnLoad ? 'true' : 'false' }}"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 overflow-y-auto bg-navy-900/45"
    aria-hidden="true"
    hidden
>
    <section
        data-ui-modal-dialog
        tabindex="-1"
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $titleId }}"
        class="w-full {{ $maxWidth }} max-h-[calc(100vh-2rem)] overflow-y-auto bg-surface border border-line rounded-card p-6 shadow-floating focus:outline-none"
    >
        <div class="flex items-start justify-between gap-4 pb-4 mb-5 border-b border-line">
            <div class="min-w-0">
                <h2 id="{{ $titleId }}" class="text-lg font-bold text-navy-900">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-muted">{{ $subtitle }}</p>
                @endif
            </div>
            <button
                type="button"
                data-ui-modal-close="{{ $id }}"
                class="min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-control border border-line text-muted hover:bg-bg hover:text-navy-900 transition-colors cursor-pointer"
                aria-label="Tutup dialog"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>

        <div>
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="flex flex-wrap justify-end gap-2 pt-4 mt-5 border-t border-line">
                {{ $footer }}
            </div>
        @endisset
    </section>
</div>
