# 38: Today vuelve a responder en 800 ms o menos

**What to build:** Today responde con un p95 de 800 ms o menos de forma repetible con la cuenta de medida. Antes de tocar código hay que saber por qué todas las peticiones, también `/login`, tardan unas tres veces más que en medidas anteriores.

**Blocked by:** None

**Status:** resolved

**Sprint:** 4

**Origen:** criterio 8 de `docs/verify/sprint-4.md`, segundo ciclo.

- [x] Se sabe de dónde sale el tiempo de más.
- [x] Today responde con un p95 de 800 ms o menos en dos pasadas seguidas de `npm run perf`.

## Comments

**2026-12-28.** No se ha cambiado código: el tiempo de más venía del acceso del contenedor a los ficheros de `C:`, montados por 9p. Un script leyó 15 ficheros de `app/` desde los dos lados.

| Momento | `stat` de 15 ficheros | Leer 15 ficheros | `/login` mediana | Today mediana / p95 |
|---|---|---|---|---|
| Antes de reiniciar (18:34) | 93 ms | 281 ms | 394 ms | 585 / 665 ms |
| Recién reiniciado Docker Desktop (18:54) | 100 ms | 325 ms | 397 ms | 654 / 787 ms |
| Unos minutos después (19:00) | 42 ms | 78 ms | 100 ms | 175 / 198 ms |
| Otra pasada (19:04) | 21 ms | 87 ms | no medido | 167 / 197 ms |

Desde Windows, el `stat` de esos ficheros tardaba 0,3 ms y leerlos 4 ms, así que el disco no era el lento. Con el entorno ya normal, `npm run test` terminó en 32 segundos, frente a los 75 a 88 de las ejecuciones anteriores.

No se ha determinado la causa de fondo. El reinicio no lo arregló al momento, y no se sabe si lo que terminó después fue algo del propio arranque o un proceso de Windows. Si vuelve a pasar, conviene medir `/login` antes de dar por malo un cambio de código. Para no depender de ese puente habría que sacar el proyecto de `C:`, que según el ADR 0010 decide Diego.
