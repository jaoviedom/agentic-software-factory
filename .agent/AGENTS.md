# Agentic Software Factory (ASF) Routing, Harness & Delegation Contract

## Project Context

- **Propósito:** (Pendiente de calibrar con `/init`)
- **Stack:** (Pendiente de auto-detectar o definir con `/init` — ver `.agent/tech-stack.md`)
- **Tipo de Interfaz:** (Web UI | Mobile | API / CLI — definido en `/init`)
- **Roles:** (Pendiente de definir con `/init`)
- **Decisiones costosas:** (Pendiente de definir con `/init`)
- **Jira (Proyecto / Sincronización):** (Pendiente de definir clave de proyecto en Jira — **Regla obligatoria:** al finalizar `/backlog`, recordar siempre al usuario sincronizar las historias con Jira y enlazar sus claves en `BACKLOG.md`)
- **Pirámide de Verificación Determinista:** (Comandos de Linter/Typecheck, Tests TDD, Mutation Check y E2E definidos en `.agent/tech-stack.md`)

## Execution Modes (`/pair` vs `/factory`)
1. **`/pair` (Interactive TDD Driver/Navigator):** Úsalo en la primera historia del proyecto (*Walking Skeleton*), cuando haya decisiones de diseño abiertas, incertidumbre en la experiencia de usuario o cuando el desarrollador quiera validar un test a la vez. En cualquier momento de `/pair`, el desarrollador puede delegar el resto de la lista de tests diciendo *"Termina el resto con `/factory`"*.
2. **`/factory` (Autonomous GDD Pipeline & Parallel Worktree Factory):** Úsalo para ejecutar **una o varias historias independientes** en bucle autónomo desde `BACKLOG.md`, `asf/stories/<slug>.md`, `asf/tasks/parallel-tasks.md` o Jira (`jira-tasks` / `jira-bugs`). Por cada historia:
   - Asegura el enriquecimiento con `/story` (`/enrich-us` en `asf/stories/<slug>.md`).
   - Ejecuta la implementación TDD y las pruebas reales bajo la regla **`AGENT MUST EXECUTE`** (unit tests + DB check, `curl`/CLI, E2E) guardando reportes en `asf/reports/<slug>/`.
   - Realiza el **Coordinator Handshake** con un subagente independiente para `/adversarial-review` (+ `/mutation-testing`) e itera en bucle hasta que queden `0 Blocker` y `0 Major` (salvo flag `no-loop` / `no bucle`).

## Delegation & Parallel Worktree Rules
1. **Authorize & Explore:** Mantén las consultas en modo solo lectura. Si la evidencia necesaria cabe en 1 lote paralelo (máximo 3 llamadas / ~10k tokens), explora e implementa directamente (inline).
2. **Cuándo delegar con `invoke_subagent`:**
   - **Exploración amplia (`research`):** Usa el subagente nativo `research` cuando necesites mapear o inspeccionar una zona amplia del repositorio sin llenar tu ventana de contexto.
   - **Ejecución de Tareas y Paralelización en `/factory` (`self` con `Role: 'Task Worker'`):**
     - Para una tarea larga en la misma copia de trabajo: `Workspace: 'inherit'` sobre `asf/tasks/<slug>.md`.
     - **Para ejecutar varias historias independientes en paralelo (`/factory`):** Verifica que no toquen los mismos archivos, crea `asf/tasks/<slug>.md` por historia e invoca múltiples subagentes `self` (`Role: 'Task Worker'`, `Workspace: 'share'` o `.worktrees/<slug>` en rama `feature/<slug>`) para que cada agente trabaje en su propio worktree aislado.
   - **Revisión Adversarial Automatizada en Contexto Limpio (`self` con `Role: 'Adversarial Reviewer'`):**
     - Invocado automáticamente por `/adversarial-review`, `/code-review` o el Paso 5 de `/factory` (y al cierre de `/pair`). Un agente implementador **nunca se revisa a sí mismo**: este subagente con contexto limpio re-ejecuta independientemente todos los comandos de la Pirámide de Verificación Determinista, aplica `/mutation-testing` sobre los archivos productivos modificados, audita contra `asf/stories/<slug>.md` y emite un veredicto (`PASS (adversarial)`, `PASS WITH GAPS` o `FAIL`).

## UI & Interface Prototyping Rules
- **Prototipado con MCP de Figma y Componentes Nativos (`/prototype` — Regla Obligatoria):**
  - Al realizar cualquier prototipo visual, **utilizar el MCP de Figma** (para leer diseños/tokens/variantes/Code Connect desde Figma o crear/sincronizar frames de diseño) y **generar siempre componentes nativos reutilizables del stack elegido en `/init`** (ej. componentes React/Vue/Svelte/Astro, partials/componentes de Django/Blade/Rails, widgets de Flutter o componentes React Native) en lugar de HTML plano monolítico.
  - Los componentes del prototipo reciben datos simulados (*mocks*) y callbacks por props/parámetros (sin lógica de negocio ni BD todavía), para que puedan evolucionar directamente al código productivo en `/pair` o `/factory`.
  - Solo si aún no existe un framework UI configurado, usar **Web Components nativos** (`customElements.define`) en `docs/prototypes/<vista>.html` como fallback (ver `docs/prototypes/ejemplo-playground.html`).
- **Proyectos con Web UI:**
  - **Catálogo Base Obligatorio de Componentes UI:** Cuando se creen los componentes de interfaz (en `/prototype`, `/pair` o `/factory`), se debe incluir la creación de la librería/catálogo base completo con componentes nativos reutilizables del stack:
    - **Acciones y Formularios:** Botones (`Button`), `Input`, `Textarea`, Filtros (`Filters`), Selectores y Listas desplegables (`Select` / `Dropdown`), Controles de selección (`Checkbox`, `Radio`, `Toggle`).
    - **Navegación y Estructura:** `Navbar`, `Footer`, `Sidebar`, `Breadcrumbs`, `Cards`, Acordeones (`Accordion`) y Pestañas (`Tabs`).
    - **Datos y Visualización:** Tablas de datos (`Data Table` — estructuras para mostrar información tabular con paginación, filtros y ordenamiento), Avatares (`Avatar`), `Badges` e insignias.
    - **Feedback, Superposiciones y Estados:** `Alert`, `Popup` / Popover, Modales (`Modal` / `<dialog>`), Indicadores de carga (`Skeleton` y `Spinner`), y Estados vacíos (`Empty State`).
  - **Reutilización Obligatoria de Componentes Creados:** Al codificar cualquier vista, pantalla o funcionalidad (en `/prototype`, `/pair` o `/factory`), **siempre se deben importar y reutilizar los componentes ya creados del catálogo base** en lugar de escribir elementos HTML crudos o duplicar componentes ad-hoc (por ejemplo, usar siempre el componente `Button`, `Input`, `Modal`, `DataTable`, etc., del proyecto).
  - **Barra de Playground en Prototipos (`PlaygroundBar`):** Todo prototipo visual interactivo debe incluir en código un componente de barra superior de controles/playground para alternar entre sus diferentes vistas y estados (`normal`, `loading`, `error`, `empty`, etc.). **Esta barra es exclusiva del código del prototipo y no debe incluirse en Figma.**
  - **Estándares Web Modernos y Diseño:** Al diseñar componentes web interactivos (modales, diálogos, popovers, formularios, tablas responsivas), consultar primero `modern-web-guidance` para asegurar el uso de primitivas web nativas y accesibles, y apoyarse en `impeccable` + `DESIGN.md` para coherencia visual.
- **Proyectos Mobile / Desktop / CLI / API:**
  - **Mobile / Desktop:** Generar los prototipos directamente con widgets/componentes nativos del SDK (ej. Flutter widgets, React Native) y su `PlaygroundBar` de estados (`normal`, `loading`, `error`, `empty`).
  - **API / CLI:** Adaptar la Fase 1 a contratos de entrada/salida (OpenAPI, esquemas JSON, ejemplos de comandos/flags CLI) en `docs/prototypes/` antes de pasar al `/backlog`.
