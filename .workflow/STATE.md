# Estado del proyecto

VERIFY del Sprint 4, segundo ciclo, cerrada el 2026-12-28: **FALLA**.

**Siguiente paso:** BUILD con los dos tickets de `docs/verify/sprint-4.md`. Si el tercer VERIFY falla, decide Diego.

## Qué falla

- Today: p95 705 a 839 ms (límite 800).
- `test`: 1 en 2 de 9 ejecuciones; rachas 101 ms (límite 100).
- Todo va lento (`/login` 355 ms, antes 100). Reiniciar Docker y medir antes de tocar código.

## Observaciones sin tocar

- El calendario dice «Only one day a month.» sobre días aún diarios.
- Cancelar el aviso de cambio de tipo pierde el foco.
- Sin revisar tema claro ni teclado completo.
- Sobran en `docs/verify/`: `sprint-4-casos.php`, `estado-recorte.*`.

## Aplazado por Diego

- Antes del ticket 15: resultado de escrituras de `Habit` y formulario repartido entre Blade y JavaScript.
- `docs/REVIEW.md`, puntos 10 a 13.

## Pendiente de Diego

- `docs/SPRINTS.md` omite los tickets 30 a 36.
- Con correo caído, la pantalla afirma haber enviado el enlace (con el 21).
- `email[]` a mano da 500.
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Tras el MVP: `README.md` y ficheros del flujo.

## Decisiones vivas

- Hábito archivado: solo lectura; archivar pone a cero la racha actual.
- Mensual desmarcado y remarcado sin recargar conserva el día anterior.
- Un aviso nuevo de `audit` detiene el sprint.

## Avisos

- La IA no toca `.env` ni `.env.example`.
- Antes de migrar: `docker compose exec mysql db-backup`.
- Los tests vacían su base.
- CSRF: probar por wifi.
- Vaciar vistas: `docker compose exec -u www-data app php artisan view:clear`.
- Navegador de prueba: no usar `password` como contraseña.
- `security-review` falla sin `origin/HEAD`.
- El ticket 23 pide credenciales de Google.

Sin bloqueos.
