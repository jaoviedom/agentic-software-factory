@props([
    'id' => null,
    'name' => 'radio',
    'label' => '',
    'description' => null,
    'checked' => false,
])

<label @if($id) for="{{ $id }}" @endif class="inline-flex items-start gap-2.5 cursor-pointer select-none">
    <input
        @if($id) id="{{ $id }}" @endif
        type="radio"
        name="{{ $name }}"
        @checked($checked)
        {{ $attributes->merge([
            'class' => 'mt-0.5 h-4 w-4 border-upqua-border text-upqua-brand focus:ring-upqua-brand cursor-pointer',
        ]) }}
    />
    <span class="text-sm leading-snug">
        <span class="font-medium text-upqua-ink block">{{ $label ?: $slot }}</span>
        @if ($description)
            <span class="text-xs text-upqua-muted block mt-0.5">{{ $description }}</span>
        @endif
    </span>
</label>
