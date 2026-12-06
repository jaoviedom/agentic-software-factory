@props([
    'id' => 'upqua-table',
    'columns' => [],
    'rows' => [],
    'pageSize' => 4,
])

<div data-upqua-datatable="{{ $id }}" data-page-size="{{ $pageSize }}" class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="w-full sm:max-w-xs">
            <x-input
                id="{{ $id }}-search"
                type="search"
                label="Filtrar tabla"
                :sr-only-label="true"
                placeholder="Filtrar registros..."
                data-dt-search
            />
        </div>
        <p class="text-xs text-upqua-muted font-mono tabular-nums" data-dt-summary></p>
    </div>

    <div class="overflow-x-auto rounded-xl border border-upqua-border bg-upqua-surface">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-upqua-canvas border-b border-upqua-border">
                    @foreach ($columns as $colIndex => $col)
                        <th scope="col" class="py-2.5 px-4 font-mono text-[11px] font-bold uppercase tracking-wide text-upqua-muted">
                            <button
                                type="button"
                                data-dt-sort="{{ $colIndex }}"
                                class="inline-flex items-center gap-1 hover:text-upqua-ink transition-colors cursor-pointer"
                            >
                                <span>{{ $col }}</span>
                                <span aria-hidden="true" class="text-[10px]">↕</span>
                            </button>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody data-dt-body class="divide-y divide-upqua-border">
                @foreach ($rows as $row)
                    <tr class="hover:bg-upqua-canvas/60 transition-colors" data-dt-row>
                        @foreach ($row as $cell)
                            <td class="py-3 px-4 text-sm text-upqua-ink whitespace-nowrap">{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between gap-3">
        <x-button variant="ghost" size="sm" data-dt-prev>Anterior</x-button>
        <span class="font-mono text-xs text-upqua-muted tabular-nums" data-dt-page-label>Página 1</span>
        <x-button variant="ghost" size="sm" data-dt-next>Siguiente</x-button>
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-upqua-datatable]').forEach((root) => {
                const pageSize = Number(root.dataset.pageSize || 5);
                const tbody = root.querySelector('[data-dt-body]');
                const allRows = Array.from(tbody.querySelectorAll('[data-dt-row]'));
                const search = root.querySelector('[data-dt-search]');
                const summary = root.querySelector('[data-dt-summary]');
                const pageLabel = root.querySelector('[data-dt-page-label]');
                const prevBtn = root.querySelector('[data-dt-prev]');
                const nextBtn = root.querySelector('[data-dt-next]');

                let page = 1;
                let query = '';
                let sortCol = null;
                let sortAsc = true;

                function render() {
                    let filtered = allRows.filter((tr) => !query || tr.textContent.toLowerCase().includes(query));

                    if (sortCol !== null) {
                        filtered.sort((a, b) => {
                            const va = a.children[sortCol]?.textContent.trim() || '';
                            const vb = b.children[sortCol]?.textContent.trim() || '';
                            return sortAsc ? va.localeCompare(vb) : vb.localeCompare(va);
                        });
                    }

                    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
                    page = Math.min(page, totalPages);
                    const start = (page - 1) * pageSize;
                    const visible = new Set(filtered.slice(start, start + pageSize));

                    filtered.forEach((tr) => tbody.appendChild(tr));
                    allRows.forEach((tr) => tr.classList.toggle('hidden', !visible.has(tr)));

                    summary.textContent = `${filtered.length} registros`;
                    pageLabel.textContent = `Página ${page} de ${totalPages}`;
                    prevBtn.disabled = page <= 1;
                    nextBtn.disabled = page >= totalPages;
                }

                search.addEventListener('input', (e) => {
                    query = e.target.value.trim().toLowerCase();
                    page = 1;
                    render();
                });

                root.querySelectorAll('[data-dt-sort]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const col = Number(btn.dataset.dtSort);
                        sortAsc = sortCol === col ? !sortAsc : true;
                        sortCol = col;
                        render();
                    });
                });

                prevBtn.addEventListener('click', () => { if (page > 1) { page--; render(); } });
                nextBtn.addEventListener('click', () => { page++; render(); });

                render();
            });
        });
    </script>
@endonce
