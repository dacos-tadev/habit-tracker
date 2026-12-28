# Estado del proyecto

- **Fase:** VERIFY del Sprint 4, cerrada el 2026-12-28 con resultado **FALLA** (primer ciclo).
- **Siguiente paso:** BUILD del Sprint 4 (`fase.ps1`): arreglar `audit`. Después, VERIFY de nuevo.

## Qué falla

`audit` sale con 1: dos avisos altos en `egulias/email-validator` 4.0.5, publicados el 28-12. Existen la 4.0.6 y la 4.0.7. Ticket propuesto en `docs/verify/sprint-4.md`. Los 8 criterios del sprint cumplen; Diego confirmó el del móvil.

## Observaciones de VERIFY

- Recién pasado a mensual, el calendario dice «Only one day a month.» aunque los días anteriores siguen la regla diaria.
- Sin revisar el tema claro ni el teclado completo.
- `docs/verify/sprint-4-casos.php` es un sobrante que Diego puede borrar.
- Nits pendientes en `.workflow/review/sprint-4.md`.

## Aplazado por Diego

- Antes del ticket 15: el resultado de las escrituras de `Habit` y el formulario repartido entre Blade y JavaScript.
- Puntos 10 a 13 de `docs/REVIEW.md`.

## Pendiente de que decida Diego

- `docs/SPRINTS.md` no lista los tickets 30 a 35.
- Con el correo caído, la pantalla afirma haber enviado el enlace (con el 21).
- `email[]` enviado a mano da 500 en Fortify.
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Al terminar el MVP: `README.md` y ficheros del flujo de trabajo.

## Decisiones vivas

- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Un mensual desmarcado y vuelto a tocar sin recargar conserva el día anterior.
- Un aviso nuevo de `audit` detiene el sprint.

## Avisos

- La IA no puede tocar `.env` ni `.env.example`.
- Base real de uso diario: `docker compose exec mysql db-backup` antes de migrar.
- Los tests vacían la base de pruebas.
- El CSRF se prueba por wifi.
- Vaciar vistas: `docker compose exec -u www-data app php artisan view:clear`.
- En el navegador de prueba, no usar `password` de contraseña.
- `security-review` falla sin `origin/HEAD`.
- El ticket 23 pide credenciales de Google.

## Bloqueos

Ninguno.
