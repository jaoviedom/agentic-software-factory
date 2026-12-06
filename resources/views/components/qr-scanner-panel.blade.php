@props([
    'sessionStart' => '07:00',
    'sessionDate' => '05 Dic 2026',
    'graceMinutes' => 15,
])

<section
    aria-labelledby="scanner-heading"
    class="bg-upqua-surface border border-upqua-border rounded-2xl p-5 sm:p-6 space-y-5"
>
    <div class="flex items-start justify-between gap-3">
        <div>
            <h1 id="scanner-heading" class="text-[17px] font-bold text-upqua-ink leading-snug">
                Escáner QR de Aprendiz
            </h1>
            <p class="font-mono text-xs text-upqua-muted tabular-nums mt-0.5">
                Inicio {{ $sessionStart }} · {{ $sessionDate }}
            </p>
        </div>
        <span
            id="grace-period-pill"
            class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-400/80 whitespace-nowrap tabular-nums"
        >
            Gracia vencida (+{{ $graceMinutes }}m)
        </span>
    </div>

    {{-- Camera Viewport --}}
    <div class="relative rounded-xl bg-upqua-dark min-h-[224px] px-6 py-8 flex flex-col items-center justify-center text-center gap-3 overflow-hidden">
        <svg width="96" height="96" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M8 28V14C8 10.6863 10.6863 8 14 8H28" stroke="#39A900" stroke-width="3" stroke-linecap="round"/>
            <path d="M68 8H82C85.3137 8 88 10.6863 88 14V28" stroke="#39A900" stroke-width="3" stroke-linecap="round"/>
            <path d="M88 68V82C88 85.3137 85.3137 88 82 88H68" stroke="#39A900" stroke-width="3" stroke-linecap="round"/>
            <path d="M28 88H14C10.6863 88 8 85.3137 8 82V68" stroke="#39A900" stroke-width="3" stroke-linecap="round"/>
            <line x1="16" y1="48" x2="80" y2="48" stroke="#39A900" stroke-width="2" stroke-dasharray="4 4"/>
        </svg>
        <p class="text-[13px] font-medium text-white/95 max-w-[260px]">
            Apunta la cámara al QR individual del aprendiz
        </p>
        <span class="font-mono text-[11px] text-emerald-300/85">
            Visor QR listo · Fallback manual disponible abajo
        </span>
    </div>

    {{-- Last Scan Feedback Banner (cierre manual + autocierre 5s) --}}
    <x-alert-banner
        id="last-scan-banner"
        role="status"
        aria-live="polite"
        variant="warning"
        title="Laura Valentina Ríos · 07:22"
        meta="+22 min"
        title-id="last-scan-name"
        meta-id="last-scan-delta"
        body-id="last-scan-detail"
    >
        Penitencia asignada: Hacer el resumen técnico de 3 minutos al cierre de la sesión.
    </x-alert-banner>

    {{-- Accessible Manual Fallback --}}
    <form id="manual-attendance-form" class="space-y-2" novalidate>
        <label for="manual-doc-input" class="block text-xs font-semibold text-upqua-muted">
            Registro manual (si la cámara no está disponible)
        </label>
        <div class="flex items-start gap-2">
            <x-input
                id="manual-doc-input"
                name="document"
                autocomplete="off"
                placeholder="Documento o nombre del aprendiz..."
            />
            <x-button type="submit" variant="primary" class="shrink-0">
                Registrar
            </x-button>
        </div>
        <p id="manual-form-feedback" class="text-xs text-red-700 min-h-[1rem]" role="alert"></p>
    </form>
</section>
