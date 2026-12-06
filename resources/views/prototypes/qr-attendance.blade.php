@php
    $mockApprentices = [
        ['id' => 1, 'name' => 'Laura Valentina Ríos', 'doc' => 'CC 1023456789', 'time' => '07:22', 'status' => 'late', 'penalty' => 'Resumen técnico 3 min al cierre'],
        ['id' => 2, 'name' => 'Mateo Alejandro Gómez', 'doc' => 'TI 1045982310', 'time' => '06:54', 'status' => 'ontime', 'penalty' => null],
        ['id' => 3, 'name' => 'Camila Andrea Torres', 'doc' => 'CC 1019876543', 'time' => '07:08', 'status' => 'ontime', 'penalty' => null],
        ['id' => 4, 'name' => 'Sebastián David Vargas', 'doc' => 'CC 1032445566', 'time' => '07:19', 'status' => 'late', 'penalty' => 'Organizar equipos al finalizar'],
        ['id' => 5, 'name' => 'Sofía Isabel Morales', 'doc' => 'TI 1056778899', 'time' => '07:12', 'status' => 'ontime', 'penalty' => null],
        ['id' => 6, 'name' => 'Andrés Felipe Castro', 'doc' => 'CC 1014223344', 'time' => '—', 'status' => 'pending', 'penalty' => null],
        ['id' => 7, 'name' => 'Daniela Fernanda Ruiz', 'doc' => 'CC 1028991122', 'time' => '—', 'status' => 'pending', 'penalty' => null],
        ['id' => 8, 'name' => 'Juan Pablo Herrera', 'doc' => 'TI 1061334455', 'time' => '—', 'status' => 'pending', 'penalty' => null],
    ];

    $mockPenalties = [
        'Hacer el resumen técnico de 3 minutos al cierre de la sesión.',
        'Organizar los equipos y sillas del ambiente al finalizar.',
        'Compartir un tip de código limpio al inicio de la próxima clase.',
        'Liderar la pausa activa de 5 minutos a mitad de jornada.',
        'Documentar los acuerdos de la sesión en el tablero del ambiente.',
        'Traer el café para el equipo en la siguiente sesión.',
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upqua — Escáner QR y Toma de Asistencia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-upqua-canvas text-upqua-ink antialiased flex flex-col">
    <x-upqua-header
        program="ADSO"
        ficha-number="2875641"
        shift="Jornada Mañana"
        room="Ambiente 304"
        instructor-name="Ing. Carlos Mendoza"
        instructor-initials="CM"
        instructor-role="Instructor"
    />

    <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-8 py-6 sm:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-[440px_1fr] gap-6 lg:gap-7 items-start">
            <x-qr-scanner-panel
                session-start="07:00"
                session-date="05 Dic 2026"
                :grace-minutes="15"
            />

            <x-attendance-roster :apprentices="$mockApprentices" />
        </div>
    </main>

    <x-footer />
    <x-penalty-modal />

    <script>
        (() => {
            const penalties = @json($mockPenalties);
            let activeFilter = 'all';
            let searchQuery = '';
            let pendingLateSelection = null;

            const filterBtns = document.querySelectorAll('.roster-filter-btn');
            const searchInput = document.getElementById('roster-search');
            const modal = document.getElementById('penalty-modal');
            const modalSummary = document.getElementById('penalty-modal-summary');
            const modalPenaltyText = document.getElementById('penalty-modal-text');
            const respinBtn = document.getElementById('penalty-respin-btn');
            const manualForm = document.getElementById('manual-attendance-form');
            const manualInput = document.getElementById('manual-doc-input');
            const manualFeedback = document.getElementById('manual-form-feedback');

            // Modern Web Guidance: Safari fallback for <dialog closedby="any">
            if (modal && !('closedBy' in HTMLDialogElement.prototype)) {
                const isOutside = (e) => {
                    const r = modal.getBoundingClientRect();
                    return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
                };
                let pressedOutside = false;
                modal.addEventListener('pointerdown', (e) => { pressedOutside = isOutside(e); });
                modal.addEventListener('pointerup', (e) => { if (pressedOutside && isOutside(e)) modal.close(); });
            }

            function updateCountersAndFilters() {
                const rows = Array.from(document.querySelectorAll('#roster-tbody tr'));
                let ontime = 0, late = 0, pending = 0, visibleCount = 0;

                rows.forEach((tr) => {
                    const st = tr.dataset.status;
                    if (st === 'ontime') ontime++;
                    else if (st === 'late') late++;
                    else pending++;

                    const matchesFilter = activeFilter === 'all' || st === activeFilter;
                    const matchesSearch = !searchQuery || tr.dataset.search.includes(searchQuery);
                    const show = matchesFilter && matchesSearch;
                    tr.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                document.getElementById('counter-ontime').textContent = ontime;
                document.getElementById('counter-late').textContent = late;
                document.getElementById('counter-pending').textContent = pending;
                document.getElementById('roster-empty-filter').classList.toggle('hidden', visibleCount > 0);
            }

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    activeFilter = btn.dataset.rosterFilter;
                    filterBtns.forEach((b) => {
                        const active = b.dataset.rosterFilter === activeFilter;
                        b.setAttribute('aria-pressed', active ? 'true' : 'false');
                        b.classList.toggle('bg-upqua-dark', active);
                        b.classList.toggle('text-white', active);
                        b.classList.toggle('bg-upqua-subtle', !active);
                        b.classList.toggle('text-upqua-muted', !active);
                    });
                    updateCountersAndFilters();
                });
            });

            searchInput.addEventListener('input', (e) => {
                searchQuery = e.target.value.trim().toLowerCase();
                updateCountersAndFilters();
            });

            function randomPenalty(exclude = '') {
                const pool = penalties.filter((p) => p !== exclude);
                return pool[Math.floor(Math.random() * pool.length)] || penalties[0];
            }

            function badgeHtml(status) {
                if (status === 'ontime') {
                    return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap bg-green-100 text-green-800"><span class="w-1.5 h-1.5 rounded-full bg-green-700" aria-hidden="true"></span>A tiempo</span>';
                }
                if (status === 'late') {
                    return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap bg-amber-100 text-amber-900"><span class="w-1.5 h-1.5 rounded-full bg-amber-700" aria-hidden="true"></span>Llegada tarde</span>';
                }
                return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap bg-slate-100 text-slate-600"><span class="w-1.5 h-1.5 rounded-full bg-slate-500" aria-hidden="true"></span>Pendiente</span>';
            }

            function applyAttendance(tr, status, timeStr, penaltyText = null) {
                tr.dataset.status = status;
                tr.querySelector('[data-col="time"]').textContent = timeStr;
                tr.querySelector('[data-col="status"]').innerHTML = badgeHtml(status);
                const penCell = tr.querySelector('[data-col="penalty"]');
                if (penaltyText) {
                    const chip = document.createElement('span');
                    chip.className = 'inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-amber-50 text-amber-900 border border-amber-400/80';
                    chip.textContent = penaltyText;
                    penCell.replaceChildren(chip);
                } else {
                    const dash = document.createElement('span');
                    dash.className = 'text-sm text-upqua-muted';
                    dash.textContent = '—';
                    penCell.replaceChildren(dash);
                }

                const name = tr.querySelector('td p:first-child').textContent;
                const banner = document.getElementById('last-scan-banner');
                const bannerName = document.getElementById('last-scan-name');
                const bannerDelta = document.getElementById('last-scan-delta');
                const bannerDetail = document.getElementById('last-scan-detail');
                const bannerClose = banner.querySelector('[data-alert-close]');

                banner.className = 'rounded-xl border px-4 py-3.5 space-y-1.5 transition-opacity duration-200 bg-amber-50 border-amber-400/80';
                bannerName.className = 'text-sm font-bold text-amber-950';
                bannerDelta.className = 'font-mono text-xs font-bold tabular-nums text-amber-900';
                bannerDetail.className = 'text-[13px] font-medium leading-snug text-amber-900';
                if (bannerClose) bannerClose.className = 'shrink-0 -mr-1 -mt-0.5 p-1 rounded-md transition-colors cursor-pointer text-amber-900 hover:bg-amber-200/60';
                bannerName.textContent = `${name} · ${timeStr}`;
                bannerDelta.textContent = '+24 min';
                bannerDetail.textContent = `Penitencia asignada: ${penaltyText}`;

                if (window.upquaStartAlertTimer) {
                    window.upquaStartAlertTimer(banner);
                }

                updateCountersAndFilters();
            }

            function openLateModalForRow(tr, timeStr) {
                const name = tr.querySelector('td p:first-child').textContent;
                const doc = tr.querySelector('td p:last-child').textContent;
                const chosen = randomPenalty();
                pendingLateSelection = { tr, timeStr, penalty: chosen };
                modalSummary.textContent = `${name} (${doc}) llegó a las ${timeStr} (+24 min después del inicio; periodo de gracia de 15 min vencido).`;
                modalPenaltyText.textContent = chosen;
                modal.showModal();
            }

            respinBtn.addEventListener('click', () => {
                if (!pendingLateSelection) return;
                const next = randomPenalty(pendingLateSelection.penalty);
                pendingLateSelection.penalty = next;
                modalPenaltyText.textContent = next;
            });

            modal.addEventListener('close', () => {
                if (modal.returnValue === 'confirm' && pendingLateSelection) {
                    applyAttendance(pendingLateSelection.tr, 'late', pendingLateSelection.timeStr, pendingLateSelection.penalty);
                }
                modal.returnValue = '';
                pendingLateSelection = null;
            });

            manualForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const query = manualInput.value.trim().toLowerCase();
                if (!query) {
                    manualFeedback.textContent = 'Ingresa un número de documento o nombre del aprendiz.';
                    return;
                }
                const match = Array.from(document.querySelectorAll('#roster-tbody tr'))
                    .find((tr) => tr.dataset.search.includes(query));

                if (!match) {
                    manualFeedback.textContent = 'No se encontró ningún aprendiz matriculado con ese documento o nombre.';
                    return;
                }
                if (match.dataset.status !== 'pending') {
                    manualFeedback.textContent = 'Este aprendiz ya tiene un registro de asistencia en la sesión actual (máximo 1 por sesión).';
                    return;
                }

                manualFeedback.textContent = '';
                manualInput.value = '';
                openLateModalForRow(match, '07:25');
            });

            updateCountersAndFilters();
        })();
    </script>
</body>
</html>
