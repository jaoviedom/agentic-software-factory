@props([
    'items' => [],
])

<div class="divide-y divide-upqua-border rounded-xl border border-upqua-border bg-upqua-surface overflow-hidden">
    @foreach ($items as $item)
        <details class="group" @if(!empty($item['open'])) open @endif>
            <summary class="flex items-center justify-between gap-3 px-4 py-3.5 text-sm font-semibold text-upqua-ink cursor-pointer list-none hover:bg-upqua-canvas transition-colors">
                <span>{{ $item['title'] }}</span>
                <svg
                    width="16"
                    height="16"
                    viewBox="0 0 16 16"
                    fill="none"
                    class="shrink-0 text-upqua-muted transition-transform duration-200 group-open:rotate-180"
                    aria-hidden="true"
                >
                    <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </summary>
            <div class="px-4 pb-4 pt-1 text-sm text-upqua-muted leading-relaxed">
                {{ $item['content'] }}
            </div>
        </details>
    @endforeach
    {{ $slot }}
</div>
