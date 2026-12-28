# 33: Un solo formulario de edición rápida y valores que no son texto

**What to build:** Today lleva el formulario de edición una sola vez y lo rellena con los datos de la tarjeta que se abre. Un campo enviado como lista no rompe la página siguiente.

**Blocked by:** 32 (Timeline decide los cambios de frecuencia)

**Status:** resolved

**Sprint:** 4

**Origen:** P2 6 y 9 de `docs/REVIEW.md`.

- [x] Con varios hábitos, el HTML de Today contiene el formulario de edición una sola vez, salvo el de una tarjeta que vuelve con errores.
- [x] La edición rápida sigue guardando, mostrando sus errores y el estado de carga, y se maneja con el teclado.
- [x] Enviar `habit_name[]` o `name[]` a mano deja la página siguiente en 200.

## Comments

**2026-12-28.** El campo compartido tampoco repone ya un `email` que no sea texto. Aparte, enviar `email[]` a mano a registro o entrada responde 500 en la propia petición, dentro de Fortify, al pasarlo a minúsculas. No es el fallo del punto 6 y queda sin tocar.
