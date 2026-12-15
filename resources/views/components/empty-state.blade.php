@props([
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'px-6 py-12 text-center flex flex-col items-center justify-center']) }}>
    <div class="w-11 h-11 rounded-card bg-bg border border-line text-navy-900 flex items-center justify-center mb-3" aria-hidden="true">
        @isset($icon)
            {{ $icon }}
        @else
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                <path d="m3.3 7 8.7 5 8.7-5"/>
                <path d="M12 22V12"/>
            </svg>
        @endisset
    </div>

    <h3 class="text-sm font-semibold text-navy-900">{{ $title }}</h3>

    @if ($description)
        <p class="mt-1 max-w-md text-sm text-muted">{{ $description }}</p>
    @endif

    @isset($action)
        <div class="mt-4">
            {{ $action }}
        </div>
    @endisset
</div>
