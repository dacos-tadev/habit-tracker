# 22: Cambiar la contraseña

**What to build:** Desde Settings, Diego cambia su contraseña escribiendo la actual. Si su cuenta no tiene contraseña, la pantalla le explica cómo crearla.

**Blocked by:** 19 (Menú Settings y tema), 21 (Recuperar la contraseña olvidada)

**Status:** ready-for-agent

**Sprint:** 7

**Historias de `docs/SPEC.md`:** 11, 16

- [ ] Pide la contraseña actual y rechaza una incorrecta con un mensaje junto al campo.
- [ ] Tras el cambio, la contraseña anterior deja de servir y las demás sesiones se cierran.
- [ ] Una cuenta sin contraseña ve la explicación y un botón para salir, en lugar del formulario.
- [ ] Las pantallas nuevas cumplen la regla de interfaz del proyecto: teclado, foco visible, contraste, `label` en cada campo y estados de carga, vacío y error.
