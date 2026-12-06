@props([
    'active' => false,
])

<button
    type="button"
    aria-pressed="{{ $active ? 'true' : 'false' }}"
    {{ $attributes->merge([
        'class' => 'px-3 py-2 sm:py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer ' . ($active ? 'bg-upqua-dark text-white' : 'bg-upqua-subtle text-upqua-muted hover:bg-upqua-border/60'),
    ]) }}
>
    {{ $slot }}
</button>
