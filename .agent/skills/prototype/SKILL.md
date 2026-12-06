---
name: prototype
description: Co-crea prototipos interactivos usando el MCP de Figma y generando siempre componentes nativos del stack elegido en /init (React, Vue, Svelte, Astro, Django partials, Flutter widgets, etc.) con barra de Playground para alternar estados (normal, loading, error, empty).
disable-model-invocation: true
---

# Prototype (Fase 1: Prototipado con MCP de Figma y Componentes Nativos del Stack)

Tu trabajo es co-crear prototipos interactivos de las pantallas o flujos clave apoyándote en el **MCP de Figma** y descomponiendo **siempre la interfaz en componentes nativos reutilizables del stack definido en `/init`** (nunca en un único bloque monolítico de HTML plano), incluyendo una **barra de Playground** para alternar los estados de la interfaz (`normal`, `loading`, `error`, `empty`) con datos simulados (*mocks*) antes de escribir lógica de negocio, modelos o base de datos.

## Paso 0: Leer el Stack Calibrado y Verificar el MCP de Figma

Antes de escribir una sola línea de código:
1. Lee `.agent/AGENTS.md` y `.agent/tech-stack.md` para confirmar el **Stack**, el **Tipo de Interfaz**, los **Roles** y las **Decisiones costosas**.
2. Si `.agent/AGENTS.md` o `.agent/tech-stack.md` aún están pendientes de calibrar, detente y sugiere ejecutar `/init` primero (o pregunta brevemente el stack si el usuario solo quiere una exploración rápida).
3. **Verificar disponibilidad del MCP de Figma:**
   - Comprueba si el servidor **MCP de Figma** está activo en la sesión.
   - Si el usuario proporciona una URL/nodo de Figma o solicita trabajar con Figma y el MCP **no** está conectado, indícale que active o conecte el plugin/MCP de Figma antes de continuar (o pregúntale si desea continuar temporalmente sin Figma usando `impeccable`).
4. Si el proyecto tiene **Web UI**, consulta primero **`modern-web-guidance`** para usar primitivas web nativas y accesibles (`<dialog>`, Popover API, validación nativa, `tabular-nums`, etc.) y apóyate en **`impeccable`** (y `DESIGN.md` si ya existe) para coherencia visual.

## Integración con el MCP de Figma y sus Skills Oficiales

Cuando el servidor **MCP de Figma** (`figma_figma`) esté disponible, úsalo como fuente de verdad visual del prototipo respetando siempre las **skills oficiales de Figma** como prerrequisito antes de invocar sus herramientas MCP:

1. **De Figma → Componentes Nativos (cuando el usuario comparte una URL, archivo o selección de Figma):**
   - **Skill obligatoria previa:** Carga **`figma-design-to-code`** antes de llamar a `get_design_context` (y `figma-swiftui` si el stack es iOS/SwiftUI, o `figma-implement-motion` si el nodo incluye animaciones).
   - Inspecciona el frame/nodo y su contexto de diseño mediante `get_design_context`, `get_variable_defs` y `get_screenshot` (estructura de capas, variantes/estados, variables/tokens de color, tipografía, espaciados, bordes y assets).
   - Consulta los mapeos de **Code Connect** (`get_code_connect_map` / skill **`figma-code-connect`**) si existen para reutilizar componentes ya registrados en el repositorio.
   - Traduce fielmente los tokens y cada bloque visual de Figma a **componentes nativos del stack elegido en `/init`** (manteniendo los props/variantes correspondientes a `normal`, `loading`, `error`, `empty`).
2. **De Idea/Prototipo → Figma (cuando se co-crea el diseño desde cero o se sincronizan cambios):**
   - **Skills obligatorias previas:** Carga **`figma-use`** antes de cualquier llamada a `use_figma`, **`figma-generate-design`** para ensamblar pantallas/vistas completas desde código o descripción, **`figma-generate-library`** si se crean tokens/componentes reutilizables con variantes, y **`figma-create-new-file`** antes de llamar a `create_new_file`.
   - Crea o actualiza el frame y los componentes del prototipo en Figma (incluyendo los estados principales de la pantalla como frames o variantes separadas, **sin incluir la barra `PlaygroundBar` en Figma**) de modo que el diseño en Figma y los componentes generados en el repositorio se mantengan alineados.
   - Si aplica, sugiere mapear los componentes creados con **`figma-code-connect`** una vez que el prototipo sea validado.
3. **Fidelidad sin sobreingeniería:**
   - Extrae colores, tipografías y radios directamente de las variables/tokens de Figma sin hardcodear valores arbitrarios ni inventar pantallas que no estén en el alcance acordado.

## Regla Obligatoria: Siempre Generar Componentes Nativos del Stack

Todo prototipo visual debe construirse mediante **componentes reutilizables nativos del stack elegido**, nunca como una sola vista monolítica ni como HTML plano desechable:

| Stack configurado en `/init` | Qué componentes generar | Ubicación recomendada |
|---|---|---|
| **React / Next.js / Vite (TSX/JSX)** | Componentes funcionales tipados (`ProductCard.tsx`, `CheckoutModal.tsx`, `PlaygroundBar.tsx`) + vista contenedora de prototipo | `src/components/prototypes/<pantalla>/` o ruta de componentes del stack + ruta/preview dedicada |
| **Vue / Nuxt** | Single File Components (`*.vue`) modulares + `PlaygroundBar.vue` | `src/components/prototypes/<pantalla>/` |
| **Svelte / SvelteKit** | Componentes `*.svelte` + `PlaygroundBar.svelte` | `src/lib/components/prototypes/<pantalla>/` |
| **Astro** | Componentes `*.astro` (e islas interactivas solo si hacen falta) + `PlaygroundBar.astro` | `src/components/prototypes/<pantalla>/` |
| **Django / Jinja / HTMX** | Plantillas parciales o componentes (`django-components` / `templates/components/<nombre>.html` incluidos con `{% include %}`) + `playground_bar.html` | `templates/components/` y `templates/prototypes/<pantalla>.html` |
| **Laravel / Blade** | Blade Components (`<x-product-card />`, `<x-playground-bar />`) | `resources/views/components/` y `resources/views/prototypes/` |
| **Rails** | ViewComponents o partials (`_<componente>.html.erb`) + `_playground_bar.html.erb` | `app/components/` o `app/views/prototypes/` |
| **Flutter** | Widgets reutilizables (`StatelessWidget` / `StatefulWidget`) + `PlaygroundBar` con controles de estado | `lib/prototypes/<pantalla>/widgets/` |
| **React Native / Expo** | Componentes nativos (`View`, `Text`, `Pressable`) + `PlaygroundBar` | `src/prototypes/<pantalla>/components/` |
| **Sin framework UI aún (exploración inicial / fallback)** | **Web Components nativos** (`customElements.define(...)` con `<template>`) autocontenidos en `docs/prototypes/<pantalla>.html` | `docs/prototypes/<pantalla>.html` (ver `docs/prototypes/ejemplo-playground.html`) |

> **Nota para proyectos API / CLI (sin UI visual):** Si el tipo de interfaz definido en `/init` es exclusivamente `API` o `CLI`, adapta esta fase generando el contrato estructurado (OpenAPI, esquemas JSON o especificación de comandos/flags con ejemplos de éxito y error) en `docs/prototypes/<recurso>.md` o `.json`.

## Anatomía Obligatoria de Cada Prototipo

1. **Catálogo Base Obligatorio de Componentes UI:**
   Cuando se creen los componentes del proyecto o prototipo, se deben crear como componentes nativos reutilizables del stack los siguientes elementos base:
   - **Acciones y Formularios:** Botones (`Button`), `Input`, `Textarea`, Filtros (`Filters`), Selectores y Listas desplegables (`Select` / `Dropdown`), Controles de selección (`Checkbox`, `Radio`, `Toggle`).
   - **Navegación y Estructura:** `Navbar`, `Footer`, `Sidebar`, `Breadcrumbs`, `Cards`, Acordeones (`Accordion`) y Pestañas (`Tabs`).
   - **Datos y Visualización:** Tablas de datos (`Data Tables` — estructuras para mostrar información tabular con paginación, filtros y ordenamiento), Avatares (`Avatar`), `Badges` e insignias.
   - **Feedback, Superposiciones y Estados:** `Alert`, `Popup` / Popover, Modales (`Modal` / `<dialog>` nativo en web), Indicadores de carga (`Skeletons` y `Spinners`), y Estados vacíos (`Empty States`).
2. **Descomposición en Componentes Reales (Reutilizables en Producción):**
   - Separa la pantalla en componentes cohesivos con props/parámetros claros (ej. encabezado, barra de búsqueda, tarjeta de ítem, panel lateral, diálogo/modal, estados de carga/error/vacío).
   - Evita duplicar marcado repetido (listas de tarjetas, skeletons, filas de tablas): renderiza a partir de datos *mock* locales iterando sobre el componente.
   - Mantén los componentes desacoplados de la lógica de negocio y de llamadas reales a API/BD (reciben datos y callbacks por props/parámetros), de modo que luego puedan evolucionar directamente al código productivo en `/pair` o `/factory`.
3. **Barra de Playground Superior (`PlaygroundBar`) — Solo en Código (No en Figma):**
   - Componente dedicado exclusivamente en el código del prototipo (fácil de retirar o desactivar en producción) fijado en la parte superior del prototipo; **no debe crearse ni incluirse en los diseños o frames de Figma**.
   - Permite alternar interactivamente al menos los 4 estados obligatorios:
     - `normal`: vista funcional con datos realistas simulados.
     - `loading`: esqueletos (*skeletons*) o indicadores de carga coherentes con el layout.
     - `error`: mensaje claro de error con acción de recuperación (*Reintentar*).
     - `empty`: estado vacío accionable con llamada a la acción (*CTA*).
   - Si la pantalla tiene roles distintos (ej. `Admin` vs `Vendedor`) o estados adicionales relevantes (ej. *offline*, *sin permisos*), agrega controles en la misma barra.
4. **Interactividad Real de UI sin Backend:**
   - Modales/diálogos (preferiblemente `<dialog>` nativo en web), filtros locales, agregar/quitar elementos en estado local y validaciones visuales deben responder a clics para validar la experiencia de punta a punta.
5. **Accesibilidad y Calidad Visual:**
   - Contraste WCAG 2.1 AA, foco visible por teclado, etiquetas `<label>` asociadas a inputs, `tabular-nums` para cifras monetarias o contadores y diseño responsivo.

## Flujo de Conversación

1. **Clarificar la pantalla, fuente Figma o flujo:** Si el usuario no proporcionó una URL/nodo de Figma ni especificó qué pantalla, roles o estados quiere prototipar, haz **una pregunta breve** para pedir el enlace de Figma (o acordar si se creará/diseñará primero con el MCP de Figma).
2. **Inspeccionar/Sincronizar en Figma vía MCP y proponer el desglose de componentes:** Extrae tokens, variantes y estructura desde el MCP de Figma (o genera el frame base en Figma si corresponde) y lista brevemente los componentes nativos del stack que se generarán y su ubicación.
3. **Generar los componentes + la vista con `PlaygroundBar`:** Crea los archivos de componentes nativos del stack fieles al diseño de Figma y monta la vista/ruta de previsualización con datos *mock*.
4. **Indicar cómo previsualizarlo y pedir feedback:** Muestra el comando o ruta para ver el prototipo en vivo (ej. `npm run dev` → `/prototypes/<pantalla>`, `python manage.py runserver`, `flutter run`, etc.) y pide ajustes iterativos.
5. **Transición a Fase 2:** Cuando el usuario valide el prototipo, sugiérele avanzar a `/backlog` para derivar las historias de usuario verticales a partir de los flujos y estados validados.

## Reglas de Oro

- **Prohibido escribir HTML plano monolítico** cuando el stack de `/init` usa un framework de componentes o plantillas.
- **No inventar requerimientos ni crear modelos/BD:** Los datos viven en *mocks* locales del prototipo; la persistencia y reglas de negocio se construyen después con TDD en `/pair` o `/factory`.
- **No crear `DESIGN.md` prematuramente:** Consolida `DESIGN.md` cuando el primer flujo visual esté validado y aprobado.
- **Prohibido incluir `PlaygroundBar` en Figma:** La barra de Playground existe únicamente en el código del prototipo para alternar estados en vivo; nunca debe diseñarse ni enviarse a frames o componentes de Figma.
- **Reutilizar siempre los componentes creados:** Al codificar cualquier pantalla o flujo (tanto en el prototipo como luego en `/pair` o `/factory`), usar siempre los componentes creados en el catálogo del proyecto en lugar de reescribir HTML crudo o duplicar piezas de UI.
- **No hacer commits autónomos.**
