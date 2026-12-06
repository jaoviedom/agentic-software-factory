@props([
    'id' => null,
    'label' => null,
    'srOnlyLabel' => false,
    'error' => null,
    'type' => 'text',
])

@php
    $inputClasses = $error
        ? 'border-red-700 bg-white focus:border-red-700'
        : 'border-upqua-border bg-upqua-canvas focus:border-upqua-brand focus:bg-white';
@endphp

<div class="w-full space-y-1.5">
    @if ($label)
        <label
            @if($id) for="{{ $id }}" @endif
            class="{{ $srOnlyLabel ? 'sr-only' : 'block text-xs font-semibold text-upqua-muted' }}"
        >
            {{ $label }}
        </label>
    @endif

    <input
        @if($id) id="{{ $id }}" @endif
        type="{{ $type }}"
        @if($error) aria-invalid="true" @endif
        {{ $attributes->merge([
            'class' => "w-full min-w-0 rounded-lg border px-3 py-2.5 sm:py-2 text-sm text-upqua-ink placeholder:text-upqua-muted/80 transition-colors {$inputClasses}",
        ]) }}
    />

    @if ($error)
        <p class="text-xs font-medium text-red-700" role="alert">{{ $error }}</p>
    @endif
</div>
