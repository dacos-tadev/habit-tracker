# 11: Elegir los días y edición rápida

**What to build:** Al tocar una tarjeta se despliega una edición rápida con el nombre, los días de la semana y Save. Cambiar los días no altera el pasado.

**Blocked by:** 05 (Ver la racha en la tarjeta), 28 (Una sola búsqueda de los días que tocan), 29 (Lista mínima de Habits)

**Status:** resolved

**Sprint:** 3

**Historias de `docs/SPEC.md`:** 37, 38, 39, 40, 41, 42

- [x] Hay que elegir al menos un día. La base de datos tampoco admite una frecuencia semanal sin días.
- [x] Un hábito que no toca hoy no aparece en Today.
- [x] Sin marcar hoy, el cambio vale desde hoy. Con hoy marcado, vale desde mañana y la marca se conserva.
- [x] Añadir el viernes a un hábito de lunes y miércoles no rompe la racha por los viernes anteriores.
- [x] Cambiar los días y deshacerlo el mismo día deja la racha y el historial como estaban.
- [x] Cambiar con hoy marcado, desmarcar y volver a cambiar deja vigente solo el último cambio.
- [x] El formulario muestra la última frecuencia guardada, aunque empiece mañana.
- [x] La tarjeta se despliega con el teclado, tiene un enlace al historial y el botón de marcar sigue siempre visible.
- [x] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
- [x] Una `Frequency` se construye con la lista de sus días, y rechaza una lista vacía o con días fuera de 1 a 7. Fuera de ella no se escriben bits, tampoco en los datos de ejemplo ni en los tests (P2 9 de `docs/REVIEW.md`).
- [x] La misma edición está en la pantalla del hábito. Así se puede deshacer el mismo día un cambio que lo quitó de Today.
- [x] `sh tests/browser/long-name.sh` sigue pasando con la tarjeta nueva. Si hacen falta más casos, su JavaScript pasa a un fichero propio (P2 10 de `docs/REVIEW.md`).

## Comments

**2026-12-27.** La tarjeta se despliega con un botón en el nombre, cuya zona de toque llega hasta la racha. En la pantalla del hábito, la misma edición está en «Edit habit». `long-name.sh` mide ahora la tarjeta con la edición abierta, sin casos nuevos. No hizo falta migración: la base ya rechazaba una frecuencia sin días.
