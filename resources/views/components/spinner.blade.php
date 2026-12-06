@props([
    'size' => 'md',
    'label' => 'Cargando...',
])

@php
    $dim = match ($size) {
        'sm' => 'w-4 h-4',
        'lg' => 'w-8 h-8',
        default => 'w-6 h-6',
    };
@endphp

<span role="status" class="inline-flex items-center gap-2 text-xs font-medium text-upqua-muted">
    <svg class="{{ $dim }} animate-spin text-upqua-brand" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" />
        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z" />
    </svg>
    <span>{{ $label }}</span>
</span>
