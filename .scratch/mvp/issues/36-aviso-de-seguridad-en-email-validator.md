# 36: `audit` vuelve a terminar con código 0 (`egulias/email-validator`)

**What to build:** `egulias/email-validator`, dependencia indirecta de Laravel y de Symfony Mailer, deja de estar en una versión con avisos de seguridad, sin añadir dependencias nuevas.

**Blocked by:** None

**Status:** resolved

**Sprint:** 4

**Origen:** criterio común de comprobaciones de `docs/verify/sprint-4.md`.

- [x] `npm run audit` termina con código 0.
- [x] `lint`, `typecheck` y `test` siguen en 0.
- [x] El registro sigue aceptando un email válido y rechazando uno que no lo es.

## Comments

**2026-12-28.** Los avisos `PKSA-q5t3-8g8c-p7t9` (inyección de comandos SMTP) y `PKSA-vkg8-98zx-4wms` (consumo cuadrático de CPU) afectan hasta la versión 4.0.5. Se actualiza solo ese paquete con `composer update egulias/email-validator` (4.0.5 a 4.0.7), así que cambia únicamente `composer.lock`. El registro lo cubren `tests/Feature/RegistrationTest.php` (email válido) y `tests/Feature/FormMessagesTest.php` (email no válido).
