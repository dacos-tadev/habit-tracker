# Estado del proyecto

- **Fase:** VERIFY del Sprint 3 cerrado el 2026-12-28 con resultado **FALLA**. Informe en `docs/verify/sprint-3.md`.
- **Qué falla:** solo `audit`, por un aviso de ese día en `league/commonmark` 2.11.5, dependencia de Laravel; la 2.12.0 ya existe. Los 15 criterios del sprint cumplen.
- **Siguiente paso:** BUILD del Sprint 3 con el ticket del informe y después VERIFY, segundo ciclo.

## Para el Sprint 4, antes del ticket 13

- `Habit::edit` compara `weekdays` con `bits()`; con la frecuencia mensual (`null`) falla. Valorar un cast a `Frequency` y que `Timeline` no admita una lista vacía.
- Buscar el hábito del usuario con `Route::bind`.

## Riesgo

Rendimiento (ADR 0010, límite 800 ms): las medidas varían mucho sin causa conocida. En VERIFY el p95 quedó entre 275 y 492 ms.

## Pendiente de que decida Diego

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
- El CSRF se prueba por la IP de la wifi: en `localhost` se acepta sin token.
- Las skills de interfaz no se activaron en BUILD.
- `security-review` falla sin `origin/HEAD`: revisar el rango a mano.
- Para el ticket 23, Diego crea antes las credenciales de Google.

## Bloqueos

Ninguno.
