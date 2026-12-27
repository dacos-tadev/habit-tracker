# 27: Today no engaña cuando algo falla

**What to build:** Lo que Diego ve en Today coincide con lo que está guardado. Cada fallo se queda en su tarjeta, y el botón «atrás» no enseña datos antiguos.

**Blocked by:** 08 (Actualizar la pestaña de ayer)

**Status:** ready-for-agent

**Sprint:** 3

**Origen:** P2 3, 4, 5 y 6 de `docs/REVIEW.md`. Historias 7, 25 y 28 de `docs/SPEC.md`.

- [ ] Cada tarjeta tiene su propio aviso, en lugar de uno común. Con dos hábitos que no se guardan se ven los dos, y tocar un hábito no borra el aviso de otro.
- [ ] Tras 10 segundos sin respuesta, el botón vuelve atrás y el mensaje dice que no hubo respuesta y que hay que recargar para comprobarlo. No afirma que no se guardó. Repetir el toque deja el resultado correcto.
- [ ] Un fallo de red inmediato conserva el mensaje actual.
- [ ] Las páginas de hábitos se envían con `Cache-Control: no-store`, con el middleware `cache.headers` de Laravel en el grupo de rutas con sesión.
- [ ] Si el navegador restaura la página al volver con «atrás» (`pageshow` con `persisted`), se recarga una sola vez aunque sea el mismo día, porque `no-store` no garantiza que no la restaure.
- [ ] Después de cerrar la sesión, «atrás» lleva a la entrada y no deja los hábitos a la vista. Se prueba en un navegador real.
- [ ] Si el navegador no conoce la zona horaria de la cuenta, el botón «+» y los de marcar funcionan. El error sigue saliendo en la consola.
- [ ] El aviso dentro de la tarjeta no saca nada de la pantalla a 320, 390 y 1280 px, tampoco con la letra grande, y cumple `.claude/rules/ui.md`.
