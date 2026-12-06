@props([
    'initials' => 'UP',
    'name' => 'Usuario',
    'src' => null,
    'size' => 'md',
    'status' => null,
])

@php
    $sizeClass = match ($size) {
        'sm' => 'w-8 h-8 text-xs',
        'lg' => 'w-12 h-12 text-base',
        default => 'w-10 h-10 text-sm',
    };

    $dotColor = match ($status) {
        'online' => 'bg-sena-green',
        'late' => 'bg-amber-500',
        'offline' => 'bg-slate-400',
        default => null,
    };
@endphp

<div class="relative inline-flex shrink-0">
    @if ($src)
        <img
            src="{{ $src }}"
            alt="{{ $name }}"
            class="{{ $sizeClass }} rounded-full object-cover border border-upqua-border"
        />
    @else
        <div
            aria-label="{{ $name }}"
            class="{{ $sizeClass }} rounded-full bg-upqua-dark text-white font-semibold flex items-center justify-center select-none"
        >
            {{ $initials }}
        </div>
    @endif

    @if ($dotColor)
        <span
            title="Estado: {{ $status }}"
            class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full {{ $dotColor }} ring-2 ring-white"
        ></span>
    @endif
</div>
