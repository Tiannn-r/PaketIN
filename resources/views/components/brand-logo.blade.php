@props([
    'variant' => 'dark',
    'size' => 'sm',
    'showTagline' => true,
])

@php
    $isDark = $variant === 'dark';
    $boxStroke = $isDark ? '#FFFFFF' : '#0F2137';
    $paketColor = $isDark ? '#FFFFFF' : '#0F2137';
    $taglineColor = $isDark ? 'rgba(255, 255, 255, 0.78)' : '#0F2137';
    $maskId = 'paketin-mark-' . \Illuminate\Support\Str::random(6);

    $sizes = [
        'sm' => ['icon' => '36', 'title' => '18px', 'tagline' => '8px', 'gap' => '10px', 'tracking' => '0.14em'],
        'md' => ['icon' => '44', 'title' => '22px', 'tagline' => '9px', 'gap' => '12px', 'tracking' => '0.16em'],
        'lg' => ['icon' => '64', 'title' => '38px', 'tagline' => '12px', 'gap' => '16px', 'tracking' => '0.18em'],
    ];
    $s = $sizes[$size] ?? $sizes['sm'];
@endphp

<span {{ $attributes->merge(['style' => "display:inline-flex;align-items:center;gap:{$s['gap']};line-height:1;user-select:none;"]) }}>
    <svg xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 120 108"
         width="{{ $s['icon'] }}"
         height="{{ round((int) $s['icon'] * 0.9) }}"
         fill="none"
         style="display:block;flex-shrink:0;"
         aria-hidden="true">
        <defs>
            <mask id="{{ $maskId }}">
                <rect width="120" height="108" fill="white"/>
                <path d="M19 42 C4 58, 12 85, 69 68 L72 75 L91 56 L64 53 L67 60 C27 72, 14 58, 19 42 Z"
                      fill="black"
                      stroke="black"
                      stroke-width="7"
                      stroke-linejoin="round"/>
            </mask>
        </defs>
        <g mask="url(#{{ $maskId }})" stroke="{{ $boxStroke }}" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M62 12 L95 31 V70 L62 89 L29 70 V31 Z"/>
            <path d="M29 31 L62 50 L95 31"/>
            <path d="M62 50 V89"/>
            <path d="M45.5 21.5 L78.5 40.5" stroke-width="6.5"/>
        </g>
        <path d="M19 42 C4 58, 12 85, 69 68 L72 75 L91 56 L64 53 L67 60 C27 72, 14 58, 19 42 Z" fill="#D48D2A"/>
    </svg>

    <span style="display:flex;flex-direction:column;gap:3px;">
        <span style="font-size:{{ $s['title'] }};font-weight:800;letter-spacing:-0.03em;line-height:1;color:{{ $paketColor }};">
            Paket<span style="color:#D48D2A;">IN</span>
        </span>
        @if ($showTagline)
            <span style="font-size:{{ $s['tagline'] }};font-weight:700;letter-spacing:{{ $s['tracking'] }};text-transform:uppercase;line-height:1.1;color:{{ $taglineColor }};white-space:nowrap;">
                EKSPEDISI &amp; LOGISTIK
            </span>
        @endif
    </span>
</span>
