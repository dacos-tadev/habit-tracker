# Estado del proyecto

- **Fase:** VERIFY del Sprint 2 (2026-12-27), primer ciclo: FALLA.
- **Hecho:** Sprint 1 y tickets 04 a 08. Informe en `docs/verify/sprint-2.md`.
- **Siguiente paso:** BUILD para arreglar el único fallo, y después VERIFY otra vez.

## El fallo

Un nombre largo sin espacios saca el botón de marcar de la pantalla: a 390 px desde unos 28 caracteres y a 320 px desde 20. Ticket propuesto en el informe, criterio 1.

## Pendiente de que decida Diego

- Si un nombre así queda fuera del criterio 1, en lugar de arreglarlo.
- Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace. Puede ir con el ticket 21.
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Borrar `backups/habit_tracker_test-2026-12-27_170446Z.sql`, copia de VERIFY con datos reales.

## Riesgo

El p95 de Today dio 799, 779 y 781 ms con límite 800. El Sprint 3 puede pasarse (ADR 0010).

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`.
- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Repositorio público; commits con el email noreply.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es la de uso diario. Copiar con `docker compose exec mysql db-backup` antes de migrar.
- Tests como `root`, Apache como `www-data`: un fallo solo web puede ser de permisos.
- `eslint .` también revisa los `.js` de `docs/`.
- En el navegador automatizado, no usar contraseñas filtradas como `password`.
- Para el ticket 23, Diego crea antes las credenciales de Google.
- En VERIFY, el hook toma las flechas por redirecciones y no admite `rm` ni `sed -i`.

## Bloqueos

Ninguno.
