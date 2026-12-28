# Estado del proyecto

- **Fase:** BUILD del Sprint 4, cerrada el 2026-12-28. Hechos los tickets 31 a 35, 13 y 14.
- **Siguiente paso:** VERIFY del Sprint 4 (`fase.ps1`).

## Para VERIFY

- `perf@example.com` recreada con el caso de la línea `perf:`. p95 de Today: 220 ms.
- `demo@example.com` sigue sin hábitos mensuales.
- Falta que Diego confirme en el móvil que las dos secciones se distinguen.
- Sin revisar el tema claro ni el teclado completo.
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
