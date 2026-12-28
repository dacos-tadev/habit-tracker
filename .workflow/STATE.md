# Estado del proyecto

- **Fase:** REVIEW del Sprint 3, hecha el 2026-12-28 sobre `2c2f37f`. Ningún P1 y quince P2.
- **Hecho:** `docs/REVIEW.md` y la checklist, ya rellenada por Diego. No se ha corregido código.
- **Siguiente paso:** planificar el Sprint 4 y escribir los tickets de los P2, con el reparto que Diego ya aprobó.

## Para el Sprint 4, antes del ticket 13

Los números son los puntos de `docs/REVIEW.md`.

- **1 y 2, los más urgentes, en su propio ticket:** Today abierta durante la medianoche marca el día anterior sin avisar, y cambiar el nombre desde una pantalla antigua deshace un cambio de días.
- **5, 7 y 8, en un ticket previo:** `Timeline` nunca vacía y a cargo de los cambios de frecuencia, 404 si el hábito se borra mientras se edita, y el hábito del usuario buscado una sola vez en la ruta.
- **3, 4, 6, 9, 14 y 15, durante el sprint.** Los dos últimos salen de la checklist: avisos de campos vacíos en la página y no del navegador, y decir dónde está el correo de verificación.

## Riesgo

- Rendimiento (ADR 0010, límite 800 ms): las medidas varían sin causa conocida. En el último VERIFY el p95 quedó entre 246 y 456 ms.
- Vistas compiladas en `/tmp` (punto 4): no ejecutar `view:cache` en `app`. Si las páginas dan 500, `docker compose exec app php artisan view:clear`.

## Pendiente de que decida Diego

- `docs/SPRINTS.md` no lista el ticket 30 y la IA no puede editarlo.
- Con el correo caído, al volver a entrar la pantalla afirma haber enviado el enlace (puede ir con el 21).
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Al terminar el MVP: qué hacer con los ficheros del flujo de trabajo y de Claude antes de enseñar el repositorio.

## Decisiones vivas

- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Repositorio público. El `README.md` se escribe con la primera versión completa.
- Con letra grande, el botón de marcar se queda a la izquierda.
- Un aviso nuevo de `audit` detiene el sprint hasta que se resuelve.

## Avisos

- La IA no puede leer ni escribir `.env` ni `.env.example`.
- La base real es de uso diario: copiar con `docker compose exec mysql db-backup` antes de migrar.
- Los tests vacían la base de pruebas: no lanzarlos durante pruebas en vivo.
- El CSRF se prueba por wifi: `localhost` lo acepta sin token.
- En pruebas con navegador, no usar `password` de contraseña: los toques no llegan.
- Sin skills de interfaz en BUILD.
- `security-review` falla sin `origin/HEAD`: revisar a mano.
- El ticket 23 pide credenciales de Google.

## Bloqueos

Ninguno.
