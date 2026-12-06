@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $variantClasses = match ($variant) {
        'dark' => 'bg-upqua-dark text-white hover:bg-upqua-dark/90',
        'secondary' => 'bg-upqua-subtle text-upqua-ink hover:bg-upqua-border/70',
        'ghost' => 'bg-transparent text-upqua-ink border border-upqua-border hover:bg-upqua-canvas',
        'danger' => 'bg-red-800 text-white hover:bg-red-900',
        default => 'bg-upqua-brand text-white hover:bg-upqua-brand-hover',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-3 py-1.5 text-xs rounded-lg',
        default => 'px-4 py-2.5 text-sm rounded-lg',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => "inline-flex items-center justify-center gap-2 font-semibold transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed {$variantClasses} {$sizeClasses}",
    ]) }}
>
    {{ $slot }}
</button>
