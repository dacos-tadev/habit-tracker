# 39: `audit` vuelve a terminar con código 0 (`nette/utils`)

**What to build:** `nette/utils`, dependencia indirecta de Laravel, deja de estar en una versión con avisos de seguridad, sin añadir dependencias nuevas.

**Blocked by:** None

**Status:** resolved

**Sprint:** 4

**Origen:** criterio común de comprobaciones; aviso aparecido en el BUILD posterior al segundo VERIFY.

- [x] `npm run audit` termina con código 0.
- [x] `lint`, `typecheck` y `test` siguen en 0.

## Comments

**2026-12-28.** El aviso `PKSA-n1cr-865k-z8y6` (gravedad baja, coste cuadrático en `Strings::toAscii()` y `webalize()`) afecta hasta la versión 4.1.6. Diego aprobó actualizar solo ese paquete con `composer update nette/utils` (4.1.6 a 4.1.7), así que cambia únicamente `composer.lock`.
