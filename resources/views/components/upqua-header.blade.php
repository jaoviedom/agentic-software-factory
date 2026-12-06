@props([
    'program' => 'ADSO',
    'fichaNumber' => '2875641',
    'shift' => 'Jornada Mañana',
    'room' => 'Ambiente 304',
    'instructorName' => 'Ing. Carlos Mendoza',
    'instructorInitials' => 'CM',
    'instructorRole' => 'Instructor',
])

<header class="bg-upqua-surface border-b border-upqua-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="shrink-0" aria-hidden="true">
                <svg width="36" height="36" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="34" height="34" rx="9" fill="#39A900" />
                    <path d="M7.5 17C10.2 12.2 13.4 10 17 10C20.6 10 23.8 12.2 26.5 17C23.8 21.8 20.6 24 17 24C13.4 24 10.2 21.8 7.5 17Z" stroke="#FFFFFF" stroke-width="2" />
                    <rect x="14" y="14" width="6" height="6" rx="1.5" fill="#FFFFFF" />
                </svg>
            </div>
            <div>
                <p class="text-lg font-bold leading-tight text-upqua-ink tracking-tight">Upqua</p>
                <p class="text-xs text-upqua-muted">Control de Asistencia SENA</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 bg-upqua-brand-soft px-3.5 py-2 rounded-lg text-[13px]">
            <span class="font-semibold text-upqua-brand tabular-nums">{{ $program }} · Ficha {{ $fichaNumber }}</span>
            <span class="text-upqua-border" aria-hidden="true">|</span>
            <span class="text-upqua-muted">{{ $shift }} · {{ $room }}</span>
        </div>

        <div class="flex items-center gap-4">
            <a href="/prototypes/ui-kit" class="text-xs font-semibold text-upqua-brand hover:underline">
                Catálogo UI
            </a>
            <div class="flex items-center gap-2.5">
                <x-avatar :initials="$instructorInitials" :name="$instructorName" size="sm" status="online" />
                <div class="leading-tight">
                    <p class="text-[13px] font-semibold text-upqua-ink">{{ $instructorName }}</p>
                    <p class="text-[11px] text-upqua-muted">{{ $instructorRole }}</p>
                </div>
            </div>
        </div>
    </div>
</header>
