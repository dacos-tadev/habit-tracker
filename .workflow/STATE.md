# Estado del proyecto

- **Fase:** VERIFY del Sprint 2 cerrado el 2026-12-27. Resultado: PASA (`docs/verify/sprint-2.md`, sobre `081049b`).
- **Hecho:** Sprints 1 y 2. Diego confirmó que crea y marca hábitos desde el móvil.
- **Siguiente paso:** abrir la fase que proponga `fase.ps1`; en el plan toca el Sprint 3 (tickets 09 a 12).

## Pendiente de que decida Diego

- Si marcar tarda más de 10 s, la pantalla dice que no se guardó, pero la marca queda guardada.
- Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace. Puede ir con el ticket 21.
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Con la letra grande, el botón de marcar baja y queda a la izquierda. A la derecha: `margin-inline-start: auto`.

## Riesgo

El p95 de Today dio entre 231 y 251 ms; en el ciclo anterior, casi 800 (límite 800). No se sabe la causa: el Sprint 3 puede pasarse (ADR 0010).

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`.
- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Repositorio público; commits con el email noreply.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es la de uso diario. Copiar con `docker compose exec mysql db-backup` antes de migrar.
- Los tests vacían la base de pruebas: no lanzarlos durante pruebas en vivo contra ella.
- `eslint .` también revisa los `.js` de `docs/`.
- En el navegador automatizado, no usar contraseñas filtradas como `password`.
- Para el ticket 23, Diego crea antes las credenciales de Google.
- En `backups/`, `habit_tracker_test-2026-12-27_183154Z.sql` solo tiene datos inventados y sobra.

## Bloqueos

Ninguno.
