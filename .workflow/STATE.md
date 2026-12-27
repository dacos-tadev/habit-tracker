# Estado del proyecto

- **Fase:** BUILD del Sprint 3 cerrado el 2026-12-27, con todos sus tickets en `resolved`. Revisión en `.workflow/review/sprint-3.md`.
- **Siguiente paso:** VERIFY del Sprint 3. Falta que Diego confirme desde el móvil que corrige un día y cambia los días.

## Para el Sprint 4, antes del ticket 13

- `Habit::edit` compara `weekdays` con `bits()`; con la frecuencia mensual (`null`) falla. Valorar un cast a `Frequency` y que `Timeline` no admita una lista vacía.
- Buscar el hábito del usuario con `Route::bind`.

## Riesgo

p95 de Today (límite 800 ms): 252 ms tras el ticket 09 y 742 a 790 al final. La edición rápida suma unos 100 ms; el resto no se sabe. Sacar las vistas compiladas de `/mnt/c` podría ayudar (719 frente a 529 ms, una comparación).

## Pendiente de que decida Diego

- Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace (puede ir con el 21).
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Con la letra grande, el botón de marcar queda a la izquierda.
- `docs/review/checklist-diego.md` sigue sin rellenar.

## Decisiones vivas

- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Repositorio público; commits con el email noreply.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es de uso diario. Copiar con `docker compose exec mysql db-backup` antes de migrar.
- Los tests vacían la base de pruebas: no lanzarlos durante pruebas en vivo.
- Las skills de interfaz no se activaron en esta sesión de BUILD.
- Para el ticket 23, Diego crea antes las credenciales de Google.

## Bloqueos

Ninguno.
