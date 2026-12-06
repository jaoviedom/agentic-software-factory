@props([
    'penalty' => null,
])

@if ($penalty)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-amber-50 text-amber-900 border border-amber-400/80']) }}>
        {{ $penalty }}
    </span>
@else
    <span class="text-sm text-upqua-muted">—</span>
@endif
