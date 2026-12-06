@props([
    'id' => null,
    'label' => '',
    'checked' => false,
])

<label @if($id) for="{{ $id }}" @endif class="inline-flex items-center justify-between gap-3 cursor-pointer select-none">
    @if ($label)
        <span class="text-sm font-medium text-upqua-ink">{{ $label }}</span>
    @endif
    <span class="relative inline-flex items-center shrink-0">
        <input
            @if($id) id="{{ $id }}" @endif
            type="checkbox"
            role="switch"
            @checked($checked)
            {{ $attributes->merge(['class' => 'peer sr-only']) }}
        />
        <span class="w-10 h-6 rounded-full bg-upqua-border transition-colors peer-checked:bg-upqua-brand peer-focus-visible:ring-2 peer-focus-visible:ring-upqua-brand peer-focus-visible:ring-offset-2"></span>
        <span class="absolute left-0.5 top-0.5 w-5 h-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-4"></span>
    </span>
</label>
