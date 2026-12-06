<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upqua — Catálogo de Componentes UI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-upqua-canvas text-upqua-ink antialiased flex flex-col">
    <x-navbar
        :items="[
            ['label' => 'Escáner QR', 'href' => '/prototypes/qr-attendance', 'active' => false],
            ['label' => 'Catálogo UI', 'href' => '/prototypes/ui-kit', 'active' => true],
        ]"
    >
        <x-slot:actions>
            <x-popover id="nav-quick-menu" trigger-label="Ayuda rápida">
                <p class="font-semibold text-upqua-ink mb-1">Paleta Corporativa SENA</p>
                <p class="text-xs text-upqua-muted">Verde Principal #39A900, Verde Secundario #007832 y Azul Institucional #00304D.</p>
            </x-popover>
        </x-slot:actions>
    </x-navbar>

    <div class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-8 py-6 grid grid-cols-1 md:grid-cols-[256px_1fr] gap-6 items-start">
        <x-sidebar
            title="Componentes Upqua"
            :items="[
                ['label' => 'Botones y Formularios', 'href' => '#formularios', 'active' => true, 'badge' => '6'],
                ['label' => 'Alertas, Popups y Modales', 'href' => '#feedback', 'active' => false, 'badge' => '4'],
                ['label' => 'Tablas, Tabs y Acordeón', 'href' => '#datos', 'active' => false, 'badge' => '3'],
                ['label' => 'Carga y Estados Vacíos', 'href' => '#estados', 'active' => false, 'badge' => '3'],
            ]"
        />

        <main class="space-y-6 min-w-0">
            <x-breadcrumbs :items="[
                ['label' => 'Inicio', 'href' => '/prototypes/qr-attendance'],
                ['label' => 'Prototipos', 'href' => '/prototypes/qr-attendance'],
                ['label' => 'Catálogo UI Kit'],
            ]" />

            <x-card id="formularios" title="Botones, Inputs, Selectores y Controles" subtitle="Primitivas de formulario accesibles con estados y paleta SENA">
                <div class="space-y-6">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <x-button variant="primary">Primary</x-button>
                        <x-button variant="dark">Dark</x-button>
                        <x-button variant="secondary">Secondary</x-button>
                        <x-button variant="ghost">Ghost</x-button>
                        <x-button variant="danger">Danger</x-button>
                        <x-button variant="primary" size="sm">Pequeño</x-button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-input id="demo-input" label="Número de Ficha" placeholder="Ej. 2875641" />
                        <x-select
                            id="demo-select"
                            label="Causal Art. 28º (Programada)"
                            :options="[
                                'medica' => 'Cita o incapacidad médica',
                                'laboral' => 'Requerimiento laboral excepcional (máx. 3 días)',
                                'religiosa' => 'Actividad de credo religioso',
                            ]"
                        />
                    </div>

                    <x-textarea id="demo-textarea" label="Observación o plan de trabajo acordado" placeholder="Describe el soporte o acuerdo con el instructor..." />

                    <div class="flex flex-wrap items-center gap-6 pt-1">
                        <x-checkbox id="demo-check" label="Adjunta soporte PDF (< 2 MB)" :checked="true" />
                        <x-radio id="demo-r1" name="tipo-inasistencia" label="Programada" :checked="true" />
                        <x-radio id="demo-r2" name="tipo-inasistencia" label="No programada" />
                        <x-toggle id="demo-toggle" label="Periodo de gracia activo" :checked="true" />
                    </div>
                </div>
            </x-card>

            <x-card id="feedback" title="Alertas (autocierre 5s), Badges, Avatares, Popup y Modal" subtitle="Componentes de retroalimentación e identidad">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <x-status-badge status="ontime" />
                        <x-status-badge status="late" />
                        <x-status-badge status="pending" />
                        <x-penalty-chip penalty="Traer el café próxima sesión" />
                        <x-avatar initials="LV" name="Laura Valentina" status="online" size="sm" />
                        <x-avatar initials="CM" name="Carlos Mendoza" status="late" size="md" />
                        <x-avatar initials="CA" name="Coordinador Académico" size="lg" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <x-alert-banner variant="success" title="Asistencia a tiempo" meta="06:54" :auto-close-ms="5000">
                            Se cierra manualmente con la X o automáticamente a los 5 segundos.
                        </x-alert-banner>
                        <x-alert-banner variant="error" title="Archivo rechazado" :auto-close-ms="5000">
                            El soporte debe estar en PDF y pesar menos de 2 MB.
                        </x-alert-banner>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <x-button variant="dark" command="show-modal" commandfor="demo-generic-modal" onclick="document.getElementById('demo-generic-modal').showModal()">
                            Abrir Modal Nativo
                        </x-button>
                        <x-popover id="demo-popover" trigger-label="Abrir Popup (Popover)" trigger-variant="secondary">
                            <p class="font-semibold mb-1">Regla Art. 28º</p>
                            <p class="text-xs text-upqua-muted">Las inasistencias no programadas tienen hasta 5 días hábiles para radicarse.</p>
                        </x-popover>
                    </div>
                </div>
            </x-card>

            <x-card id="datos" title="Data Table (Filtros, Ordenamiento y Paginación), Tabs y Acordeón">
                <div class="space-y-6">
                    <x-data-table
                        :columns="['Ficha', 'Programa', 'Jornada', 'Ambiente', 'Estado']"
                        :rows="[
                            ['2875641', 'ADSO', 'Mañana', 'Ambiente 304', 'Activa'],
                            ['2875642', 'Multimedia', 'Tarde', 'Ambiente 201', 'Activa'],
                            ['2875690', 'Redes de Datos', 'Noche', 'Ambiente 105', 'Activa'],
                            ['2875705', 'Contabilidad', 'Mañana', 'Ambiente 402', 'Cerrada'],
                            ['2875712', 'Gestión Logística', 'Tarde', 'Ambiente 110', 'Activa'],
                        ]"
                        :page-size="3"
                    />

                    <x-tabs
                        id="kit-tabs"
                        :tabs="[
                            ['id' => 'prog', 'label' => 'Programadas (1 día antes)', 'content' => 'Citas médicas, diligencias electorales/judiciales, representación SENA, credo religioso con plan de trabajo y licencias.'],
                            ['id' => 'noprog', 'label' => 'No programadas (5 días hábiles)', 'content' => 'Fuerza mayor o caso fortuito: calamidad doméstica, salud, seguridad o urgencias de familiares dependientes.'],
                        ]"
                    />

                    <x-accordion :items="[
                        ['title' => '¿Qué pasa si el aprendiz llega después del periodo de gracia?', 'content' => 'Se registra como llegada tarde y el sistema asigna una penitencia aleatoria.', 'open' => true],
                        ['title' => '¿Qué formato deben tener los soportes?', 'content' => 'Obligatoriamente PDF con un peso estrictamente menor a 2 MB.'],
                    ]" />
                </div>
            </x-card>

            <x-card id="estados" title="Indicadores de Carga (Skeletons & Spinners) y Estado Vacío">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <div class="space-y-4">
                        <x-spinner label="Sincronizando asistencias de la ficha..." />
                        <x-skeleton :lines="4" />
                    </div>
                    <x-empty-state
                        title="Sin justificaciones pendientes"
                        description="Todos los soportes radicados por los aprendices de la Ficha 2875641 ya fueron revisados."
                    >
                        <x-button variant="primary" size="sm">Crear nueva ficha</x-button>
                    </x-empty-state>
                </div>
            </x-card>
        </main>
    </div>

    <x-modal id="demo-generic-modal" title="Confirmar revisión de justificación">
        <p>¿Deseas aprobar el soporte PDF cargado por el aprendiz bajo el Artículo 28º del Reglamento SENA?</p>
        <x-slot:footer>
            <form method="dialog" class="flex gap-2">
                <x-button type="submit" variant="secondary" value="cancel">Cancelar</x-button>
                <x-button type="submit" variant="primary" value="ok">Aprobar soporte</x-button>
            </form>
        </x-slot:footer>
    </x-modal>

    <x-footer />
</body>
</html>
