# ADR 0001: Stack Base y Decisiones Arquitectónicas Iniciales

- **Fecha:** [YYYY-MM-DD — actualizado durante `/init`]
- **Estado:** [Plantilla / Aceptado]
- **Decisores:** Desarrollador (Navigator) & Antigravity (Driver)

---

## 1. Contexto

Se requiere una base tecnológica ligera, robusta y mantenible para el desarrollo del proyecto guiado por **Agentic Software Factory (ASF)** en pasos delgados de corte vertical, evitando sobrediseño (YAGNI) y manteniendo un ciclo TDD estricto.

*(Este ADR se completa o actualiza automáticamente al ejecutar la Fase 0 con `/init` tras auto-detectar o acordar el stack con el usuario).*

## 2. Decisiones Tecnológicas (Stack)

1. **Lenguaje, Runtime y Framework Principal:** `[Por definir en /init — ej. Django (Python 3.12+) / Next.js (TypeScript) / FastAPI / Astro / Flutter / Go]`. Se prioriza el uso de las primitivas estándar del framework evitando capas prematuras de servicios o abstracciones no justificadas.
2. **Tipo de Interfaz y Frontend:** `[Por definir en /init — ej. Web UI / Mobile / REST API / CLI]`.
   - **Si incluye Web UI:**
     - **Impeccable:** Regula la coherencia visual, jerarquía, paleta y tipografía (`DESIGN.md`).
     - **Modern Web Guidance:** Regula el uso de estándares web modernos y primitivas nativas (`<dialog>`, popovers, formularios accesibles, WCAG).
   - **Si es Mobile / API / CLI:** Se rige por las convenciones de interfaz documentadas en [`.agent/tech-stack.md`](../../.agent/tech-stack.md).
3. **Persistencia y Testing:** `[Por definir en /init — ej. SQLite/PostgreSQL + Pytest / Vitest / flutter test]` con ciclo TDD estricto (Rojo → Verde → Refactor).

## 3. Decisiones Costosas (Límites de Alcance)

- **Topología / Organización:** `[Por definir en /init — ej. Instancia/tienda única vs. multi-tenant]`
- **Moneda, Idioma y Localización:** `[Por definir en /init — ej. Moneda única local e idioma español]`
- **Seguridad y Roles:** `[Por definir en /init — Roles definidos en .agent/AGENTS.md]`
- **Operación / Integraciones:** `[Por definir en /init — ej. Operación online directa sin sincronización offline]`

## 4. Consecuencias

- **Positivas:** Máxima velocidad de iteración, cero abstracciones innecesarias (YAGNI), suite de pruebas rápida y alineada con el stack en [`.agent/tech-stack.md`](../../.agent/tech-stack.md).
- **Riesgos controlados:** Si en el futuro cambia alguna de las decisiones costosas, requerirá una refactorización explícita acordada con el usuario (Navigator), no una anticipación en el código actual.
