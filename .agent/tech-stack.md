# Guía Técnica del Stack y Arnés de Verificación - Agentic Software Factory (ASF)

> **Estado:** Plantilla base (Pendiente de calibrar con `/init`).  
> Cuando ejecutes `/init`, el agente auto-detectará o te preguntará el stack de tu proyecto y adaptará este documento con las convenciones, reglas de interfaz y comandos de la **Pirámide de Verificación Determinista** específicos de tu tecnología.  
> *(Puedes ver un ejemplo completo para Django Fullstack en [`.agent/examples/django-fullstack.md`](examples/django-fullstack.md)).*

---

## 1. Stack Seleccionado

- **Lenguaje y Runtime:** `[Por definir en /init — ej. Python 3.12+ / TypeScript (Node 22) / Dart 3 / Go 1.23]`
- **Framework Principal:** `[Por definir en /init — ej. Django / Next.js / FastAPI / Astro / Flutter]`
- **Persistencia / Datos:** `[Por definir en /init — ej. SQLite / PostgreSQL / Prisma / Drift]`
- **Interfaz / UI:** `[Por definir en /init — ej. Web UI con Tailwind CSS / Mobile Widgets / REST API / CLI]`
- **Testing & Mutation Framework:** `[Por definir en /init — ej. Pytest (+ mutmut) / Vitest (+ Stryker) / flutter test / go test]`

---

## 2. Principios de Agentic Software Factory (ASF) Aplicados al Stack

1. **No inventar requerimientos:** No crear modelos, esquemas, rutas, componentes ni endpoints que no estén en los criterios de aceptación acordados de la historia activa.
2. **Lo más simple que funcione (Simple Design / YAGNI):** Empezar con los mecanismos estándar y directos del framework elegido. No introducir capas adicionales (`services/`, `repositories/`, `factories/`, middlewares complejos) "por si acaso"; sugerir refactorizaciones solo cuando una señal concreta en el código lo justifique.
3. **Corte vertical y pequeño:** Cada historia atraviesa todas las capas necesarias (datos, lógica/backend, interfaz) para entregar valor verificable de punta a punta.
4. **Sugerir, no decidir:** Los patrones arquitectónicos, optimizaciones prematuras o refactorizaciones complejas se sugieren al usuario; la decisión final es siempre del usuario (Navigator).
5. **Dos modos de ejecución TDD enlazados (`/pair` ↔ `/factory`):**
   - **`/pair` (Paso a paso interactivo):** Un test a la vez → mostrar que falla (rojo) → código mínimo (~50 líneas o máx. 3 archivos) → mostrar que pasa (verde) → parar y pedir confirmación (con posibilidad de hacer *handoff* del resto de la lista a `/factory`).
   - **`/factory` (Factoría autónoma Goal-Driven en serie o en worktrees paralelos):** Enriquecer con `/story` (`/enrich-us`) → iterar autónomamente en ciclos Rojo-Verde-Refactor → ejecutar obligatoriamente todas las pruebas (`AGENT MUST EXECUTE` con reportes en `asf/reports/<slug>/`) → pasar por un subagente independiente con `/adversarial-review` + `/mutation-testing` en bucle hasta lograr `0 Blocker` y `0 Major`.

---

## 3. Convenciones de Backend / Core / Datos

*(Se completa automáticamente durante `/init` con las reglas idiomáticas del lenguaje/framework: manejo de modelos/esquemas, transacciones, prevención de consultas N+1, enrutamiento y validación de entradas).*

---

## 4. Convenciones de Interfaz (Según el Tipo de Proyecto)

### Si el proyecto tiene Web UI:
- **Prototipado con MCP de Figma y Componentes (`/prototype`):**
  - Todo prototipo visual debe apoyarse en el **MCP de Figma** (lectura de diseños, tokens, variantes y Code Connect o creación/sincronización de frames) y construirse siempre mediante **componentes nativos reutilizables del stack** (ej. React `.tsx`, Vue `.vue`, Svelte `.svelte`, Astro `.astro`, Django partials/components) desacoplados con datos *mock* y una barra `PlaygroundBar` en código para alternar estados (`normal`, `loading`, `error`, `empty`), nunca en HTML plano monolítico. La `PlaygroundBar` no debe incluirse en Figma.
  - **Catálogo Base Obligatorio al Crear Componentes:** Cuando se creen los componentes UI del proyecto, deben incluirse: botones, `input`, `textarea`, filtros, selectores y listas desplegables, controles de selección (`checkbox`, `radio`, `toggle`), `alert`, `popup`, `badges`, `Navbar`, `footer`, `sidebar`, `Breadcrumbs`, `Cards`, tablas de datos (`Data Tables` con paginación, filtros y ordenamiento), acordeones y pestañas, avatares e insignias, modales, indicadores de carga (`Skeletons` & `Spinners`) y estados vacíos (`Empty States`).
  - **Reutilización Obligatoria al Codificar:** Al implementar cualquier pantalla, flujo o historia (en `/prototype`, `/pair` o `/factory`), **siempre se deben usar los componentes ya creados del catálogo** en lugar de duplicar marcado o usar etiquetas HTML/UI crudas directamente.
- **Diseño y Coherencia Visual (`impeccable` + `DESIGN.md`):**
  - Apoyar todo trabajo de interfaz visual en la skill **`impeccable`** (`.agent/skills/impeccable/`) y en los tokens y reglas de `DESIGN.md`.
  - Si el usuario define una referencia visual (ej. [https://designeer.xyz](https://designeer.xyz) u otra guía), inspeccionar su estructura, tipografía y paleta para generar o mantener `DESIGN.md` en la raíz del proyecto.
  - Auditar accesibilidad (WCAG 2.1 AA), diseño responsivo y jerarquía visual antes de dar por buena una vista.
- **Estándares Web Modernos (`modern-web-guidance`):**
  - Antes de codificar componentes interactivos en HTML/CSS/JS (modales, diálogos, popovers, tablas responsivas, validación de formularios, atajos de teclado), consultar **Modern Web Guidance**.
  - Priorizar siempre primitivas nativas del navegador (`<dialog>` con `showModal()`, Popover API, validación nativa accesible, `tabular-nums` para datos numéricos) sobre librerías pesadas o scripts ad-hoc.
- **Estilos (Tailwind CSS u otro sistema acordado):**
  - En entornos de producción, compilar los estilos localmente según el bundler o CLI del proyecto (evitar CDN de desarrollo en producción).

### Si el proyecto es Mobile / Desktop / API / CLI:
- **Mobile / Desktop:** Seguir las guías de componentes nativos del SDK (ej. Material/Cupertino en Flutter), accesibilidad (labels semánticos, contraste, tamaños táctiles) y diseño responsivo.
- **API / Servicios:** Definir contratos claros de entrada/salida, validación estricta de payloads, códigos de estado HTTP semánticos y respuestas de error consistentes.
- **CLI:** Seguir convenciones POSIX/estándar de argumentos, flags (`--help`, `--version`), códigos de salida (`0` éxito, `!= 0` error) y separación de `stdout` / `stderr`.

---

## 5. Seguridad por Diseño (OWASP Top 10)

Todo código productivo generado en cualquier stack debe cumplir estos controles mínimos de **OWASP Top 10** (y se audita obligatoriamente en `/adversarial-review` y `/security-audit`):

1. **A01 — Broken Access Control:** Aplicar *deny-by-default*. Verificar autenticación, rol y **propiedad del recurso (`IDOR` / scoping por usuario u organización)** en cada endpoint/acción en servidor. Incluir protección CSRF en formularios/sesiones web.
2. **A02 — Cryptographic Failures:** **Cero secretos hardcodeados** (usar variables de entorno). Contraseñas hasheadas con algoritmos seguros del stack (Argon2 / bcrypt / PBKDF2). Cookies de sesión con `HttpOnly`, `Secure` (en prod) y `SameSite`.
3. **A03 — Injection (SQLi, XSS, Command/Template):** Usar consultas parametrizadas u ORM (nunca concatenar strings en SQL). Escapar toda salida HTML (prohibido `|safe`, `dangerouslySetInnerHTML`, `innerHTML` sin sanitización explícita). Evitar `eval`, `exec` o llamadas de shell con input del usuario.
4. **A04 — Insecure Design:** Validar todas las reglas de negocio y límites en el servidor (nunca confiar solo en validación cliente). Usar *allowlists* explícitas de campos para evitar *mass assignment*. Proteger operaciones críticas contra *race conditions* / doble envío con transacciones atómicas.
5. **A05 — Security Misconfiguration:** `DEBUG=False` en producción, headers de seguridad (CSP, HSTS, `X-Frame-Options`, `X-Content-Type-Options`) y respuestas de error que nunca expongan *stack traces* ni detalles internos al cliente.
6. **A06 — Vulnerable & Outdated Components:** Ejecutar auditoría de dependencias del stack (`pip-audit`, `npm audit`, `cargo audit`, `govulncheck`, etc.) como parte de la Capa 1 o pre-despliegue.
7. **A07 — Identification & Authentication Failures:** Protección contra fuerza bruta/rate limiting en login y recuperación de contraseña, expiración de tokens y evitar enumeración de usuarios.
8. **A08 — Software & Data Integrity Failures:** Verificar firmas criptográficas en webhooks y prohibir deserialización insegura (`pickle.loads`, `yaml.load` inseguro) sobre datos no confiables.
9. **A09 — Security Logging & Monitoring Failures:** Registrar eventos sensibles (fallos de acceso, cambios de permisos, acciones administrativas) **sin escribir jamás contraseñas, tokens ni PII sensible en logs**.
10. **A10 — SSRF:** Si el servidor hace peticiones HTTP a URLs derivadas de entrada del usuario, validar esquema (`https`), bloquear rangos IP internos/privados y usar *allowlists* de dominios.

---

## 6. Testing, Ciclo TDD y Reglas Anti-Tautología

- **Ubicación de pruebas:** `[Por definir en /init — ej. tests/ o __tests__/]`
- **Enfoque de prueba:** Probar comportamiento observable a través de la interfaz pública (endpoints, vistas, componentes, comandos o funciones públicas), no detalles de implementación interna.
- **Valores esperados (Prohibido tests tautológicos):** El valor esperado proviene del criterio de aceptación acordado, **nunca** calculado copiando la misma fórmula o lógica del código productivo.
- **Inmutabilidad de pruebas acordadas:** Nunca modificar, saltar o relajar las aserciones de un test para forzar un pase verde. La solución debe corregirse en el código productivo.

---

## 7. Pirámide de Verificación Determinista (Cierre de `/pair`, `/factory` y `/adversarial-review`)

Para evitar que el Code Review humano se convierta en cuello de botella, antes de dar una historia por cerrada (en `/pair`, `/factory` o `/adversarial-review`) el agente debe ejecutar él mismo (`AGENT MUST EXECUTE`) estas 4 capas deterministas:

1. **Capa 1 — Chequeo Estático, Linter, Tipos, Esquemas y Seguridad SAST/Dependencias:**
   - Comando(s): `[Por definir en /init — ej. python manage.py check && python manage.py makemigrations --check --dry-run && bandit -r . | npm run lint && npm run typecheck && npm audit --audit-level=high | dart analyze | cargo check]`
2. **Capa 2 — Suite TDD (Unitaria e Integración):**
   - Comando: `[Por definir en /init — ej. pytest | npx vitest run | flutter test | go test ./...]` (100% en verde).
3. **Capa 3 — Calidad de Pruebas / Mutation Check (Opcional o Semántico):**
   - Comando o Regla: `[Por definir en /init — ej. mutmut run --paths-to-mutate <archivo> | npx stryker run | Verificación semántica en /adversarial-review con /mutation-testing]`.
4. **Capa 4 — E2E / Verificación Visual y Accesibilidad (Si aplica):**
   - Comando o Checklist: `[Por definir en /init — ej. npx playwright test | Verificación manual y de accesibilidad contra DESIGN.md y prototipo]`.

---

## 8. Prohibiciones Explícitas

1. **NO** escribir código productivo sin antes haber aprobado el listado de tests (en `/pair`) o tener la historia enriquecida en `asf/stories/<slug>.md` (en `/factory`).
2. **NO** crear archivos o abstracciones adicionales (servicios, repositorios, factories, helpers genéricos) antes de que la solución simple lo requiera.
3. **NO** editar, comentar o relajar tests aprobados para ocultar un fallo.
4. **NO** hacer commits de git de forma autónoma.
