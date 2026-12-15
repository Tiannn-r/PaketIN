@props([
    'padded' => true,
])

<section {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-card overflow-hidden']) }}>
    @isset($header)
        <div class="px-5 sm:px-6 py-4 border-b border-line flex flex-wrap items-center justify-between gap-3">
            {{ $header }}
        </div>
    @endisset

    <div class="{{ $padded ? 'p-5 sm:p-6' : '' }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="px-5 sm:px-6 py-4 border-t border-line bg-bg">
            {{ $footer }}
        </div>
    @endisset
</section>
