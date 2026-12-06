<dialog
    id="penalty-modal"
    closedby="any"
    aria-labelledby="penalty-modal-title"
    class="w-[calc(100%-2rem)] max-w-[460px] rounded-2xl bg-upqua-surface border border-upqua-border p-0 shadow-xl text-upqua-ink"
>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-4">
            <h1 id="penalty-modal-title" class="text-lg font-bold text-upqua-ink leading-snug">
                Llegada tarde registrada
            </h1>
            <x-status-badge status="late" />
        </div>

        <p id="penalty-modal-summary" class="text-sm text-upqua-muted leading-relaxed">
            Laura Valentina Ríos (CC 1023456789) llegó a las 07:22 (+22 min después del inicio; periodo de gracia de 15 min vencido).
        </p>

        <div class="rounded-xl bg-amber-50 border border-amber-400/80 p-4 space-y-1.5">
            <p class="font-mono text-[11px] font-bold tracking-wide uppercase text-amber-900">
                Penitencia asignada aleatoriamente
            </p>
            <p id="penalty-modal-text" class="text-base font-bold text-amber-950 leading-snug">
                Hacer el resumen técnico de 3 minutos al cierre de la sesión.
            </p>
        </div>

        <form method="dialog" class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <x-button variant="secondary" id="penalty-respin-btn">
                Sortear otra
            </x-button>
            <div class="flex items-center gap-2">
                <x-button type="submit" variant="primary" value="confirm" autofocus>
                    Confirmar asistencia
                </x-button>
            </div>
        </form>
    </div>
</dialog>
