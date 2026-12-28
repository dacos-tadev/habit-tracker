# Estado del proyecto

- **Fase:** VERIFY del Sprint 3, segundo ciclo, cerrada el 2026-12-28. **Pasa.**
- **Hecho:** los quince criterios del sprint y las cuatro comprobaciones cumplen sobre `2491ff0`. Diego confirmó el móvil. Informe en `docs/verify/sprint-3.md`.
- **Siguiente paso:** REVIEW del Sprint 3, con `fase.ps1`.

## Para el Sprint 4, antes del ticket 13

- `Habit::edit` compara `weekdays` con `bits()`; con la frecuencia mensual (`null`) falla. Valorar un cast a `Frequency` y que `Timeline` no admita una lista vacía.
- Buscar el hábito del usuario con `Route::bind`.

## Riesgo

Rendimiento (ADR 0010, límite 800 ms): las medidas varían mucho sin causa conocida. En este VERIFY el p95 quedó entre 246 y 456 ms.

## Pendiente de que decida Diego

- `docs/SPRINTS.md` no lista el ticket 30 y la IA no puede editarlo.
- Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace (puede ir con el 21).
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Con la letra grande, el botón de marcar queda a la izquierda.
- La checklist de Diego sigue sin rellenar.

## Decisiones vivas

- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Repositorio público.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es de uso diario: copiar con `docker compose exec mysql db-backup` antes de migrar.
- Los tests vacían la base de pruebas: no lanzarlos durante pruebas en vivo.
- El CSRF se prueba por la wifi: en `localhost` se acepta sin token.
- En pruebas con navegador, no usar `password` como contraseña: los toques dejan de llegar.
- Sin skills de interfaz en BUILD.
- `security-review` falla sin `origin/HEAD`: revisar a mano.
- El ticket 23 pide credenciales de Google.

## Bloqueos

Ninguno.
