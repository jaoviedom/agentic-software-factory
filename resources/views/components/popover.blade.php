@props([
    'id',
    'triggerLabel' => 'Opciones',
    'triggerVariant' => 'ghost',
    'triggerSize' => 'sm',
])

<div class="relative inline-block">
    <x-button :variant="$triggerVariant" :size="$triggerSize" popovertarget="{{ $id }}">
        {{ $triggerLabel }}
    </x-button>

    <div
        id="{{ $id }}"
        popover
        {{ $attributes->merge([
            'class' => 'mt-2 w-64 rounded-xl bg-upqua-surface border border-upqua-border shadow-lg p-3 text-sm text-upqua-ink',
        ]) }}
    >
        {{ $slot }}
    </div>
</div>
