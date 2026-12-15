@props([
    'status',
])

@php
    $normalized = trim((string) $status);

    $config = match ($normalized) {
        'Terkirim', 'Aktif', 'Sudah Disetor' => [
            'classes' => 'bg-success-bg text-success-text',
            'icon' => 'check',
        ],
        'Dikirim' => [
            'classes' => 'bg-info-bg text-info-text',
            'icon' => 'truck',
        ],
        'Diterima', 'Transit', 'Belum Disetor', 'Perlu Verifikasi', 'Perlu verifikasi' => [
            'classes' => 'bg-warning-bg text-warning-text',
            'icon' => 'clock',
        ],
        'Gagal Kirim', 'Retur', 'Nonaktif' => [
            'classes' => 'bg-danger-bg text-danger-text',
            'icon' => 'alert',
        ],
        default => [
            'classes' => 'bg-navy-50 text-navy-900',
            'icon' => 'dot',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-badge text-xs font-semibold whitespace-nowrap ' . $config['classes']]) }}>
    @if ($config['icon'] === 'check')
        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
    @elseif ($config['icon'] === 'truck')
        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
        </svg>
    @elseif ($config['icon'] === 'clock')
        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>
        </svg>
    @elseif ($config['icon'] === 'alert')
        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
        </svg>
    @else
        <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0" aria-hidden="true"></span>
    @endif
    <span>{{ $slot->isNotEmpty() ? $slot : $normalized }}</span>
</span>
