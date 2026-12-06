@props([
    'title' => 'Sin registros disponibles',
    'description' => 'No se encontraron elementos para mostrar en este momento.',
])

<div {{ $attributes->merge(['class' => 'py-10 px-4 text-center space-y-4 rounded-2xl border border-dashed border-upqua-border bg-upqua-surface']) }}>
    <div class="w-12 h-12 rounded-full bg-upqua-subtle text-upqua-muted mx-auto flex items-center justify-center" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="16" rx="2" />
            <path d="M3 10h18" />
            <path d="M9 15h6" />
        </svg>
    </div>
    <div class="space-y-1">
        <h3 class="text-base font-bold text-upqua-ink">{{ $title }}</h3>
        <p class="text-sm text-upqua-muted max-w-md mx-auto">{{ $description }}</p>
    </div>
    @if (trim($slot) !== '')
        <div>{{ $slot }}</div>
    @endif
</div>
