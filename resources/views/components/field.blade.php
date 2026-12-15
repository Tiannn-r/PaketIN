@props([
    'name',
    'label' => null,
    'id' => null,
    'type' => 'text',
    'value' => null,
    'helper' => null,
    'required' => false,
    'inputmode' => null,
    'autocomplete' => null,
    'rows' => 3,
])

@php
    $fieldId = $id ?? str_replace(['[', ']'], ['_', ''], $name);
    $helperId = $helper ? $fieldId . '-helper' : null;
    $errorKey = preg_replace('/\[(.*?)\]/', '.$1', $name);
    $hasError = $errors->has($errorKey);
    $errorId = $hasError ? $fieldId . '-error' : null;
    $describedBy = collect([$helperId, $errorId])->filter()->implode(' ');
    $currentValue = old($errorKey, $value);

    $controlBase = 'w-full rounded-control border bg-surface text-sm text-ink placeholder:text-muted transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-900';
    $controlState = $hasError
        ? 'border-danger-text focus:border-danger-text'
        : 'border-line focus:border-navy-900';
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $fieldId }}" class="block text-sm font-medium text-ink">
            {{ $label }}
            @if ($required)
                <span class="text-danger-text" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($type === 'textarea')
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            @if ($required) required aria-required="true" @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['class', 'label', 'helper', 'required', 'type', 'value', 'id', 'name', 'rows'])->merge(['class' => $controlBase . ' ' . $controlState . ' px-3.5 py-2.5']) }}
        >{{ $currentValue }}</textarea>
    @else
        <input
            type="{{ $type }}"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            @if ($type !== 'password' && $currentValue !== null) value="{{ $currentValue }}" @endif
            @if ($required) required aria-required="true" @endif
            @if ($inputmode) inputmode="{{ $inputmode }}" @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['class', 'label', 'helper', 'required', 'type', 'value', 'id', 'name'])->merge(['class' => $controlBase . ' ' . $controlState . ' min-h-[44px] sm:min-h-[40px] px-3.5']) }}
        >
    @endif

    @if ($helper)
        <p id="{{ $helperId }}" class="text-xs text-muted">{{ $helper }}</p>
    @endif

    @if ($hasError)
        <p id="{{ $errorId }}" class="text-xs font-medium text-danger-text" role="alert">
            {{ $errors->first($errorKey) }}
        </p>
    @endif
</div>
