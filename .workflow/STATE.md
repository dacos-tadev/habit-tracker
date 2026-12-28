# Estado del proyecto

- **Fase:** BUILD del Sprint 4, segundo ciclo, cerrada el 2026-12-28.
- **Siguiente paso:** VERIFY del Sprint 4 (`fase.ps1`), si no lo hizo la tarea nocturna.

## Hecho

Todos los tickets resueltos. El 36 sube `egulias/email-validator` a 4.0.7 y las cuatro comprobaciones pasan. El primer VERIFY solo falló por `audit`.

## Observaciones de VERIFY, sin tocar

- El calendario dice «Only one day a month.» sobre días aún diarios.
- Sin revisar tema claro ni teclado completo.
- Sobran `sprint-4-casos.php` y los dos `estado-recorte.*` de `docs/verify/`.

## Aplazado por Diego

- Antes del ticket 15: el resultado de las escrituras de `Habit` y el formulario repartido entre Blade y JavaScript.
- Puntos 10 a 13 de `docs/REVIEW.md`.

## Pendiente de que decida Diego

- `docs/SPRINTS.md` no lista los tickets 30 a 36.
- Con el correo caído, la pantalla afirma haber enviado el enlace (con el 21).
- `email[]` enviado a mano da 500 en Fortify.
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Tras el MVP: `README.md` y ficheros del flujo.

## Decisiones vivas

- Un hábito archivado es de solo lectura y archivar pone a cero la racha actual.
- Un mensual desmarcado y vuelto a tocar sin recargar conserva el día anterior.
- Un aviso nuevo de `audit` detiene el sprint.

## Avisos

- La IA no puede tocar `.env` ni `.env.example`.
- Antes de migrar: `docker compose exec mysql db-backup`.
- Los tests vacían la base de pruebas.
- El CSRF se prueba por wifi.
- Vaciar vistas: `docker compose exec -u www-data app php artisan view:clear`.
- En el navegador de prueba, no usar `password` de contraseña.
- `security-review` falla sin `origin/HEAD`.
- El ticket 23 pide credenciales de Google.

## Bloqueos

Ninguno.
