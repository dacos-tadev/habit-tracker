# 11: Elegir los días y edición rápida

**What to build:** Al tocar una tarjeta se despliega una edición rápida con el nombre, los días de la semana y Save. Cambiar los días no altera el pasado.

**Blocked by:** 05 (Ver la racha en la tarjeta)

**Status:** ready-for-agent

**Sprint:** 3

**Historias de `docs/SPEC.md`:** 37, 38, 39, 40, 41, 42

- [ ] Hay que elegir al menos un día. La base de datos tampoco admite una frecuencia semanal sin días.
- [ ] Un hábito que no toca hoy no aparece en Today.
- [ ] Sin marcar hoy, el cambio vale desde hoy. Con hoy marcado, vale desde mañana y la marca se conserva.
- [ ] Añadir el viernes a un hábito de lunes y miércoles no rompe la racha por los viernes anteriores.
- [ ] Cambiar los días y deshacerlo el mismo día deja la racha y el historial como estaban.
- [ ] Cambiar con hoy marcado, desmarcar y volver a cambiar deja vigente solo el último cambio.
- [ ] El formulario muestra la última frecuencia guardada, aunque empiece mañana.
- [ ] La tarjeta se despliega con el teclado, tiene un enlace al historial y el botón de marcar sigue siempre visible.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
