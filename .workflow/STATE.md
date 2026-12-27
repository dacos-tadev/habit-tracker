# Estado del proyecto

- **Fase:** BUILD del Sprint 2, segunda vuelta, cerrada (2026-12-27).
- **Hecho:** Sprint 1, tickets 04 a 08 y el 24, que arregla el único fallo de VERIFY. Revisión en `.workflow/review/sprint-2.md`.
- **Siguiente paso:** VERIFY del Sprint 2 otra vez, empezando por el criterio 1. Además de las cuatro comprobaciones, `sh tests/browser/long-name.sh`.

## Pendiente de que decida Diego

- Aprobar `agent-browser` en `docs/PROJECT.md`: lo usa la comprobación del nombre largo.
- Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace. Puede ir con el ticket 21.
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Borrar `backups/habit_tracker_test-2026-12-27_170446Z.sql`, copia de VERIFY con datos reales.
- Con la letra al doble de tamaño y 320 px, Today mide 463 px de ancho. Sin investigar.

## Riesgo

El p95 de Today dio 799, 779 y 781 ms con límite 800. El Sprint 3 puede pasarse (ADR 0010).

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`.
- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Repositorio público; commits con el email noreply.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es la de uso diario. Copiar con `docker compose exec mysql db-backup` antes de migrar.
- `docker` y `git commit` ya no piden confirmación (user settings, pedido por Diego).
- Tests como `root`, Apache como `www-data`: un fallo solo web puede ser de permisos.
- `eslint .` también revisa los `.js` de `docs/`.
- En el navegador automatizado, no usar contraseñas filtradas como `password`.
- Para el ticket 23, Diego crea antes las credenciales de Google.
- En VERIFY, el hook toma las flechas por redirecciones y no admite `rm` ni `sed -i`.

## Bloqueos

Ninguno.
