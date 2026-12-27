# Estado del proyecto

- **Fase:** BUILD del Sprint 3 cerrado el 2026-12-27, con todos sus tickets en `resolved`. Revisión en `.workflow/review/sprint-3.md`.
- **Siguiente paso:** VERIFY del Sprint 3. Falta que Diego confirme desde el móvil que corrige un día y cambia los días.

## Para el Sprint 4, antes del ticket 13

- `Habit::edit` compara `weekdays` con `bits()`; con la frecuencia mensual (`null`) falla. Valorar un cast a `Frequency` y que `Timeline` no admita una lista vacía.
- Buscar el hábito del usuario con `Route::bind`.

## Riesgo

Rendimiento (ADR 0010, límite 800 ms). Las medidas de un mismo día varían hasta el triple sin saber por qué. Today llegó a 1089 ms de p95; con las vistas compiladas en `/tmp` (`compose.yaml`, decidido por Diego) bajó a 669, con la pantalla del hábito en 726. Margen escaso: cada componente Blade repetido por tarjeta cuenta.

## Pendiente de que decida Diego

- Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace (puede ir con el 21).
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Con la letra grande, el botón de marcar queda a la izquierda.
- La checklist de Diego sigue sin rellenar.

## Decisiones vivas

- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Repositorio público; commits con el email noreply.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es de uso diario. Copiar con `docker compose exec mysql db-backup` antes de migrar.
- Los tests vacían la base de pruebas: no lanzarlos durante pruebas en vivo.
- Las skills de interfaz no se activaron en esta sesión de BUILD.
- `security-review` falla sin `origin/HEAD`: revisar el rango a mano.
- Para el ticket 23, Diego crea antes las credenciales de Google.

## Bloqueos

Ninguno.
