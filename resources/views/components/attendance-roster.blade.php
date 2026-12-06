@props([
    'apprentices' => [],
])

<section
    aria-labelledby="roster-heading"
    class="bg-upqua-surface border border-upqua-border rounded-2xl p-4 sm:p-6 space-y-5"
>
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 id="roster-heading" class="text-lg font-bold text-upqua-ink leading-snug">
                Listado de Aprendices
            </h2>
            <p class="text-[13px] text-upqua-muted">
                <span id="counter-total" class="font-mono font-semibold tabular-nums">{{ count($apprentices) }}</span> aprendices registrados en la sesión
            </p>
        </div>

        <div class="grid grid-cols-3 sm:flex sm:flex-wrap items-center gap-2 w-full sm:w-auto" aria-label="Resumen de asistencia">
            <div class="inline-flex items-center justify-center gap-1.5 bg-upqua-canvas px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-lg border border-upqua-border/60">
                <span id="counter-ontime" class="font-mono text-[15px] font-bold text-green-800 tabular-nums">0</span>
                <span class="text-xs font-medium text-upqua-muted">A tiempo</span>
            </div>
            <div class="inline-flex items-center justify-center gap-1.5 bg-upqua-canvas px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-lg border border-upqua-border/60">
                <span id="counter-late" class="font-mono text-[15px] font-bold text-amber-800 tabular-nums">0</span>
                <span class="text-xs font-medium text-upqua-muted">Tarde</span>
            </div>
            <div class="inline-flex items-center justify-center gap-1.5 bg-upqua-canvas px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-lg border border-upqua-border/60">
                <span id="counter-pending" class="font-mono text-[15px] font-bold text-slate-600 tabular-nums">0</span>
                <span class="text-xs font-medium text-upqua-muted">Pend.</span>
            </div>
        </div>
    </div>

    {{-- Search & Filter Pills --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="w-full sm:max-w-xs">
            <x-input
                id="roster-search"
                type="search"
                label="Buscar aprendiz por nombre o documento"
                :sr-only-label="true"
                placeholder="Buscar por nombre o documento..."
            />
        </div>

        <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filtrar por estado">
            @foreach ([['all', 'Todos'], ['ontime', 'A tiempo'], ['late', 'Tarde'], ['pending', 'Pendientes']] as [$filterId, $filterLabel])
                <x-filter-pill
                    :active="$filterId === 'all'"
                    data-roster-filter="{{ $filterId }}"
                    class="roster-filter-btn"
                >
                    {{ $filterLabel }}
                </x-filter-pill>
            @endforeach
        </div>
    </div>

    {{-- Mobile-First Stacked Cards (< md) + Desktop Table (md+) --}}
    <div class="md:overflow-x-auto md:rounded-xl md:border md:border-upqua-border">
        <table class="w-full text-left border-collapse block md:table">
            <thead class="hidden md:table-header-group">
                <tr class="bg-upqua-canvas border-b border-upqua-border">
                    <th scope="col" class="py-2.5 px-4 font-mono text-[11px] font-bold uppercase tracking-wide text-upqua-muted">
                        Aprendiz
                    </th>
                    <th scope="col" class="py-2.5 px-4 font-mono text-[11px] font-bold uppercase tracking-wide text-upqua-muted">
                        Hora
                    </th>
                    <th scope="col" class="py-2.5 px-4 font-mono text-[11px] font-bold uppercase tracking-wide text-upqua-muted">
                        Estado
                    </th>
                    <th scope="col" class="py-2.5 px-4 font-mono text-[11px] font-bold uppercase tracking-wide text-upqua-muted">
                        Penitencia asignada
                    </th>
                </tr>
            </thead>
            <tbody id="roster-tbody" class="block space-y-2.5 md:space-y-0 md:table-row-group md:divide-y md:divide-upqua-border bg-transparent md:bg-upqua-surface">
                @foreach ($apprentices as $apprentice)
                    <tr
                        data-apprentice-id="{{ $apprentice['id'] }}"
                        data-status="{{ $apprentice['status'] }}"
                        data-search="{{ strtolower($apprentice['name'] . ' ' . $apprentice['doc']) }}"
                        class="grid grid-cols-[1fr_auto] gap-x-3 gap-y-2 p-3.5 rounded-xl border border-upqua-border bg-upqua-surface md:table-row md:p-0 md:rounded-none md:border-0 hover:bg-upqua-canvas/60 transition-colors"
                    >
                        <td class="block md:table-cell md:py-3.5 md:px-4">
                            <p class="text-sm font-semibold text-upqua-ink">{{ $apprentice['name'] }}</p>
                            <p class="font-mono text-xs text-upqua-muted tabular-nums">{{ $apprentice['doc'] }}</p>
                        </td>
                        <td class="block md:table-cell md:py-3.5 md:px-4 font-mono text-[13px] font-medium text-upqua-ink tabular-nums whitespace-nowrap text-right md:text-left" data-col="time">
                            {{ $apprentice['time'] }}
                        </td>
                        <td class="block col-span-2 md:col-span-1 md:table-cell md:py-3.5 md:px-4" data-col="status">
                            <x-status-badge :status="$apprentice['status']" />
                        </td>
                        <td class="block col-span-2 md:col-span-1 md:table-cell md:py-3.5 md:px-4" data-col="penalty">
                            <x-penalty-chip :penalty="$apprentice['penalty']" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p id="roster-empty-filter" class="hidden text-center text-sm text-upqua-muted py-6">
        No hay aprendices que coincidan con el filtro actual.
    </p>
</section>
