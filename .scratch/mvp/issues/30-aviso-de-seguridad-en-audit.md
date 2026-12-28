# 30: `audit` vuelve a terminar con código 0

**What to build:** `league/commonmark`, dependencia indirecta de Laravel, deja de estar en una versión con aviso de seguridad, sin añadir dependencias nuevas.

**Blocked by:** nada

**Status:** resolved

**Sprint:** 3

**Origen:** criterio común de comprobaciones de `docs/verify/sprint-3.md`.

- [x] `npm run audit` termina con código 0.
- [x] `lint`, `typecheck` y `test` siguen en 0.
- [x] El correo de verificación se sigue enviando con su enlace.

## Comments

**2026-12-28.** El aviso `PKSA-xfng-ksst-nh51` afecta a las versiones desde la 2.3.0 y anteriores a la 2.12.0. Se actualiza solo ese paquete con `composer update league/commonmark` (2.11.5 a 2.12.0), así que cambia únicamente `composer.lock`. El enlace del correo lo comprueba `tests/Feature/EmailVerificationTest.php`, que lo saca del HTML ya renderizado.
