@props([
    'items' => [],
    'title' => 'Menú Upqua',
])

<aside aria-label="{{ $title }}" class="w-full md:w-64 bg-upqua-surface border border-upqua-border rounded-2xl p-4 space-y-4">
    <div class="px-2">
        <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-upqua-muted">{{ $title }}</p>
    </div>
    <nav class="space-y-1">
        @foreach ($items as $item)
            <a
                href="{{ $item['href'] ?? '#' }}"
                @if(!empty($item['active'])) aria-current="page" @endif
                class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ !empty($item['active']) ? 'bg-upqua-dark text-white font-semibold' : 'text-upqua-ink hover:bg-upqua-subtle' }}"
            >
                <span>{{ $item['label'] }}</span>
                @if (!empty($item['badge']))
                    <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded-full {{ !empty($item['active']) ? 'bg-sena-green text-white' : 'bg-upqua-subtle text-upqua-muted' }}">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </nav>
    {{ $slot }}
</aside>
