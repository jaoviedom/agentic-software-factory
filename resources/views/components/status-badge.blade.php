@props([
    'status' => 'pending',
])

@php
    $config = match ($status) {
        'ontime' => [
            'label' => 'A tiempo',
            'classes' => 'bg-green-100 text-green-800',
            'dot' => 'bg-green-700',
        ],
        'late' => [
            'label' => 'Llegada tarde',
            'classes' => 'bg-amber-100 text-amber-900',
            'dot' => 'bg-amber-700',
        ],
        default => [
            'label' => 'Pendiente',
            'classes' => 'bg-slate-100 text-slate-600',
            'dot' => 'bg-slate-500',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap ' . $config['classes']]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $config['dot'] }}" aria-hidden="true"></span>
    {{ $config['label'] }}
</span>
