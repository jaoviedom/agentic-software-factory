@props([
    'id' => 'upqua-tabs',
    'tabs' => [],
])

<div data-upqua-tabs="{{ $id }}" class="space-y-4">
    <div role="tablist" aria-label="Secciones" class="flex flex-wrap items-center gap-1 border-b border-upqua-border pb-2">
        @foreach ($tabs as $index => $tab)
            <button
                type="button"
                role="tab"
                id="{{ $id }}-tab-{{ $tab['id'] }}"
                aria-controls="{{ $id }}-panel-{{ $tab['id'] }}"
                aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                data-tab-target="{{ $tab['id'] }}"
                class="px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors cursor-pointer {{ $index === 0 ? 'bg-upqua-brand-soft text-upqua-brand' : 'text-upqua-muted hover:text-upqua-ink hover:bg-upqua-subtle' }}"
            >
                {{ $tab['label'] }}
            </button>
        @endforeach
    </div>

    <div>
        @foreach ($tabs as $index => $tab)
            <div
                role="tabpanel"
                id="{{ $id }}-panel-{{ $tab['id'] }}"
                aria-labelledby="{{ $id }}-tab-{{ $tab['id'] }}"
                data-tab-panel="{{ $tab['id'] }}"
                class="{{ $index === 0 ? '' : 'hidden' }} text-sm text-upqua-ink"
            >
                {{ $tab['content'] ?? '' }}
            </div>
        @endforeach
        {{ $slot }}
    </div>
</div>

@once
    <script>
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-tab-target]');
            if (!btn) return;
            const root = btn.closest('[data-upqua-tabs]');
            const target = btn.dataset.tabTarget;

            root.querySelectorAll('[data-tab-target]').forEach((b) => {
                const active = b.dataset.tabTarget === target;
                b.setAttribute('aria-selected', active ? 'true' : 'false');
                b.classList.toggle('bg-upqua-brand-soft', active);
                b.classList.toggle('text-upqua-brand', active);
                b.classList.toggle('text-upqua-muted', !active);
            });

            root.querySelectorAll('[data-tab-panel]').forEach((p) => {
                p.classList.toggle('hidden', p.dataset.tabPanel !== target);
            });
        });
    </script>
@endonce
