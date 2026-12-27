# Estado del proyecto

- **Fase:** REVIEW del Sprint 2, hecha el 2026-12-27 sobre `sprint-1.2..5d05398`. Resultado: 0 P1 y 10 P2 sin corregir (`docs/REVIEW.md`). El Sprint 3 está planificado con ellos. VERIFY había pasado sobre `081049b`.
- **Hecho:** Sprints 1 y 2. Diego confirmó que crea y marca hábitos desde el móvil.
- **Siguiente paso:** Diego rellena `docs/review/checklist-diego.md`; lo que encuentre se añade como ticket. Después, BUILD del Sprint 3 con `fase.ps1 build`, en este orden: 26, 27, 28, 09, 10, 29, 11 y 12.

## Pendiente de que decida Diego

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
- `security-review` falla sin `origin/HEAD`, y con todo subido no encuentra cambios: hay que revisar el rango a mano.

## Bloqueos

Ninguno.
