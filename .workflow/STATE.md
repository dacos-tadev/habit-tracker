# Estado del proyecto

- **Fase:** REVIEW del Sprint 3, cerrada el 2026-12-28. Ningún P1 y quince P2 en `docs/REVIEW.md`; la checklist está rellenada.
- **Siguiente paso:** planificar el Sprint 4 y escribir los tickets de los P2.

## Reparto aprobado para el Sprint 4

Son los puntos de `docs/REVIEW.md`:

- **1 y 2, un ticket, lo más urgente:** marcas en el día equivocado a medianoche y días deshechos desde una pantalla antigua.
- **5, 7 y 8, otro ticket, antes del 13.**
- **3, 4, 6, 9, 14 y 15:** durante el sprint. Del 10 al 13, aplazados.

## Riesgo

- Rendimiento (ADR 0010, límite 800 ms): las medidas varían sin causa conocida; último p95, entre 246 y 456 ms.
- No ejecutar `view:cache` en `app`. Si las páginas dan 500: `docker compose exec app php artisan view:clear`.

## Pendiente de que decida Diego

- `docs/SPRINTS.md` no lista el ticket 30.
- Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace (puede ir con el 21).
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Al terminar el MVP: `README.md` y qué hacer con los ficheros del flujo de trabajo.

## Decisiones vivas

- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Repositorio público.
- Un aviso nuevo de `audit` detiene el sprint.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es de uso diario: copiar con `docker compose exec mysql db-backup` antes de migrar.
- Los tests vacían la base de pruebas: no lanzarlos durante pruebas en vivo.
- El CSRF se prueba por wifi, no en `localhost`.
- En el navegador de prueba, no usar `password` de contraseña.
- Sin skills de interfaz en BUILD.
- `security-review` falla sin `origin/HEAD`: revisar a mano.
- El ticket 23 pide credenciales de Google.

## Bloqueos

Ninguno.
