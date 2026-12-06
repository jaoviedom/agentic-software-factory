@props([
    'id',
    'title' => '',
])

<dialog
    id="{{ $id }}"
    closedby="any"
    aria-labelledby="{{ $id }}-title"
    {{ $attributes->merge([
        'class' => 'w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-upqua-surface border border-upqua-border p-0 shadow-xl text-upqua-ink',
    ]) }}
>
    <div class="p-6 space-y-4">
        <div class="flex items-start justify-between gap-4">
            <h1 id="{{ $id }}-title" class="text-lg font-bold text-upqua-ink leading-snug">
                {{ $title }}
            </h1>
            <form method="dialog">
                <button
                    type="submit"
                    aria-label="Cerrar diálogo"
                    class="p-1.5 rounded-lg text-upqua-muted hover:bg-upqua-subtle hover:text-upqua-ink transition-colors cursor-pointer"
                >
                    <svg width="18" height="18" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M12 4L4 12M4 4L12 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>
        </div>

        <div class="text-sm text-upqua-muted leading-relaxed">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="pt-2 flex flex-wrap items-center justify-end gap-2">
                {{ $footer }}
            </div>
        @endisset
    </div>
</dialog>
