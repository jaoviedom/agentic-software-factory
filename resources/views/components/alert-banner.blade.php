@props([
    'variant' => 'warning',
    'title' => '',
    'meta' => null,
    'dismissible' => true,
    'autoCloseMs' => 5000,
    'titleId' => null,
    'metaId' => null,
    'bodyId' => null,
])

@php
    $styles = match ($variant) {
        'success' => [
            'wrap' => 'bg-green-50 border-green-300',
            'title' => 'text-green-900',
            'meta' => 'text-green-800',
            'body' => 'text-green-800',
            'close' => 'text-green-800 hover:bg-green-200/60',
        ],
        'error' => [
            'wrap' => 'bg-red-50 border-red-300',
            'title' => 'text-red-900',
            'meta' => 'text-red-800',
            'body' => 'text-red-800',
            'close' => 'text-red-800 hover:bg-red-200/60',
        ],
        'info' => [
            'wrap' => 'bg-sky-50 border-sky-300',
            'title' => 'text-sky-900',
            'meta' => 'text-sky-800',
            'body' => 'text-sky-800',
            'close' => 'text-sky-800 hover:bg-sky-200/60',
        ],
        default => [
            'wrap' => 'bg-amber-50 border-amber-400/80',
            'title' => 'text-amber-950',
            'meta' => 'text-amber-900',
            'body' => 'text-amber-900',
            'close' => 'text-amber-900 hover:bg-amber-200/60',
        ],
    };
@endphp

<div
    data-upqua-alert
    data-auto-close="{{ (int) $autoCloseMs }}"
    {{ $attributes->merge(['class' => "rounded-xl border px-4 py-3.5 space-y-1.5 transition-opacity duration-200 {$styles['wrap']}"]) }}
>
    <div class="flex items-start justify-between gap-2">
        <div class="flex flex-wrap items-center gap-2 min-w-0">
            <p @if($titleId) id="{{ $titleId }}" @endif class="text-sm font-bold {{ $styles['title'] }}">
                {{ $title }}
            </p>
            @if ($meta)
                <span @if($metaId) id="{{ $metaId }}" @endif class="font-mono text-xs font-bold tabular-nums {{ $styles['meta'] }}">
                    {{ $meta }}
                </span>
            @endif
        </div>

        @if ($dismissible)
            <button
                type="button"
                data-alert-close
                aria-label="Cerrar alerta"
                class="shrink-0 -mr-1 -mt-0.5 p-1 rounded-md transition-colors cursor-pointer {{ $styles['close'] }}"
            >
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M12 4L4 12M4 4L12 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        @endif
    </div>

    <div @if($bodyId) id="{{ $bodyId }}" @endif class="text-[13px] font-medium leading-snug {{ $styles['body'] }}">
        {{ $slot }}
    </div>
</div>

@once
    <script>
        (() => {
            if (window.__upquaAlertInit) return;
            window.__upquaAlertInit = true;

            const timers = new WeakMap();

            window.upquaCloseAlert = (el) => {
                if (!el) return;
                clearTimeout(timers.get(el));
                el.classList.add('hidden');
            };

            window.upquaStartAlertTimer = (el) => {
                if (!el) return;
                clearTimeout(timers.get(el));
                el.classList.remove('hidden');
                const ms = Number(el.dataset.autoClose || 0);
                if (ms > 0) {
                    const t = setTimeout(() => window.upquaCloseAlert(el), ms);
                    timers.set(el, t);
                }
            };

            document.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-alert-close]');
                if (!btn) return;
                window.upquaCloseAlert(btn.closest('[data-upqua-alert]'));
            });

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('[data-upqua-alert]').forEach((el) => {
                    if (!el.classList.contains('hidden')) {
                        window.upquaStartAlertTimer(el);
                    }
                });
            });
        })();
    </script>
@endonce
