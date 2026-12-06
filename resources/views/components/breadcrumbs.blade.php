@props([
    'items' => [],
])

<nav aria-label="Ruta de navegación" class="text-xs text-upqua-muted">
    <ol class="flex flex-wrap items-center gap-1.5">
        @foreach ($items as $index => $item)
            <li class="inline-flex items-center gap-1.5">
                @if ($index > 0)
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" class="text-upqua-border" aria-hidden="true">
                        <path d="M6 12L10 8L6 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                @endif

                @if (!empty($item['href']) && $index < count($items) - 1)
                    <a href="{{ $item['href'] }}" class="hover:text-upqua-brand transition-colors font-medium">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span aria-current="page" class="font-semibold text-upqua-ink">
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
