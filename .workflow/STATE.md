# Estado del proyecto

Tercer BUILD del sprint 4 cerrado el 2026-12-28: tickets 37 a 39.

**Siguiente:** tercer VERIFY. Si falla, decide Diego.

## Antes de verificar

- Medir `/login` (`npm run perf -- /login`; en Git Bash, `MSYS_NO_PATHCONV=1`): bien, 100 ms; con 300 o más, los tiempos no valen.
- La lentitud es del puente entre Docker y `C:`; va y viene (ticket 38). Sacar el proyecto de `C:` lo decide Diego (ADR 0010).
- Últimas: Today p95 197 a 439 ms; `test` 32 a 41 s.

## Observaciones sin tocar

- El calendario dice «Only one day a month.» sobre días aún diarios.
- Cancelar el aviso de cambio de tipo pierde el foco.
- Sin revisar tema claro ni teclado.
- Sobran en `docs/verify/`: `sprint-4-casos.php`, `Sprint4CasosTest.php`, `estado-recorte.*`.

## Aplazado por Diego

- Antes del ticket 15: escrituras de `Habit` y formulario duplicado en Blade y JavaScript.
- `docs/REVIEW.md`, puntos 10 a 13.

## Pendiente de Diego

- `docs/SPRINTS.md` omite los tickets 30 a 39.
- Con correo caído, afirma haber enviado el enlace (con el 21).
- `email[]` a mano da 500.
- `tsc` no revisa `scripts/perf.js`: pide `@types/node`.
- Tras el MVP: `README.md`, ficheros del flujo.

## Decisiones vivas

- Hábito archivado: solo lectura; archivar pone a cero la racha actual.
- Mensual desmarcado y remarcado sin recargar conserva el día anterior.
- Un aviso nuevo de `audit` detiene el sprint.

## Avisos

- No tocar `.env` ni `.env.example`.
- Antes de migrar: `docker compose exec mysql db-backup`.
- Los tests vacían su base.
- CSRF: probar por wifi.
- Vaciar vistas: `docker compose exec -u www-data app php artisan view:clear`.
- Navegador de prueba: nunca contraseña `password`.
- `security-review` falla sin `origin/HEAD`.
- El ticket 23 pide credenciales Google.

Sin bloqueos.
