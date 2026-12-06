@props([
    'id' => null,
    'label' => null,
    'error' => null,
    'rows' => 3,
])

@php
    $textareaClasses = $error
        ? 'border-red-700 bg-white focus:border-red-700'
        : 'border-upqua-border bg-upqua-canvas focus:border-upqua-brand focus:bg-white';
@endphp

<div class="w-full space-y-1.5">
    @if ($label)
        <label @if($id) for="{{ $id }}" @endif class="block text-xs font-semibold text-upqua-muted">
            {{ $label }}
        </label>
    @endif

    <textarea
        @if($id) id="{{ $id }}" @endif
        rows="{{ $rows }}"
        @if($error) aria-invalid="true" @endif
        {{ $attributes->merge([
            'class' => "w-full min-w-0 rounded-lg border px-3 py-2.5 text-sm text-upqua-ink placeholder:text-upqua-muted/80 transition-colors {$textareaClasses}",
        ]) }}
    >{{ $slot }}</textarea>

    @if ($error)
        <p class="text-xs font-medium text-red-700" role="alert">{{ $error }}</p>
    @endif
</div>
