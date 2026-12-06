@props([
    'title' => null,
    'subtitle' => null,
])

<section {{ $attributes->merge(['class' => 'bg-upqua-surface border border-upqua-border rounded-2xl overflow-hidden']) }}>
    @if ($title || isset($header))
        <div class="px-5 py-4 border-b border-upqua-border flex flex-wrap items-center justify-between gap-3">
            <div>
                @if ($title)
                    <h3 class="text-base font-bold text-upqua-ink">{{ $title }}</h3>
                @endif
                @if ($subtitle)
                    <p class="text-xs text-upqua-muted mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            {{ $header ?? '' }}
        </div>
    @endif

    <div class="p-5">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="px-5 py-3.5 bg-upqua-canvas border-t border-upqua-border">
            {{ $footer }}
        </div>
    @endisset
</section>
