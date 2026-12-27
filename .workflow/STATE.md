# Estado del proyecto

- **Fase:** BUILD del Sprint 2 cerrado el 2026-12-27.
- **Hecho:** Sprint 1 (verificado) y tickets 04 a 08. Revisión en `.workflow/review/sprint-2.md`, sin Important abiertos.
- **Siguiente paso:** VERIFY del Sprint 2, con las líneas `aceptacion:` y `perf:` de `docs/SPRINTS.md`.

## Para VERIFY

- **Riesgo:** el p95 de Today dio 790 a 857 ms (límite 800), con la máquina lenta. Volver a medir con `npm run perf`. Si no llega, decide Diego (ADR 0010).
- Diego dice haber hecho lo pedido (variables, `db:seed`, prueba en el móvil). El criterio del móvil se le confirma en VERIFY.
- En el navegador automatizado, no usar contraseñas filtradas como `password`: el aviso de Chrome bloquea los clics.

## Pendiente de que decida Diego

- Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace. Puede ir con el ticket 21.
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.

## Decisiones vivas

- Si algo se contradice, manda `docs/PROJECT.md`.
- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Repositorio público; commits con el email noreply.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es la de uso diario. Copiar con `docker compose exec mysql db-backup` antes de migrar.
- Tests como `root`, Apache como `www-data`: un fallo solo web puede ser de permisos.
- Para el ticket 23, Diego crea antes las credenciales de Google.
- En VERIFY, el hook toma las flechas por redirecciones.

## Bloqueos

Ninguno.
