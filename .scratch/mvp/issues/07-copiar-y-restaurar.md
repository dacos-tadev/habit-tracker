# 07: Copiar y restaurar la base de datos

**What to build:** Un comando guarda una copia de la base de datos real y otro la restaura, para no perder el historial al aplicar migraciones o por un error.

**Blocked by:** 01 (Laravel en Docker con las cuatro comprobaciones)

**Status:** resolved

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 70

- [x] La copia queda en una carpeta del ordenador que Git ignora, con la fecha en el nombre.
- [x] La restauración se prueba en una base de datos distinta de la real, y los datos recuperados coinciden con los originales.
- [x] Restaurar sobre la base real pide confirmación.
- [x] Los dos comandos y cuándo usarlos están en `docs/PROJECT.md`.

## Comments

**2026-12-27.** Resultados:

- `db-backup` y `db-restore` se ejecutan dentro del contenedor `mysql` y dejan las copias en `backups/`, que Git ignora.
- La base real se copió y se restauró en `habit_tracker_test`: las sumas de comprobación de las tablas coinciden. Ese día todavía no tenía hábitos.
- Con datos (25 hábitos y 19.104 marcas) se probó en un MySQL desechable: copia, restauración en la base de tests, borrado y restauración sobre la base de nombre `habit_tracker`. Las sumas coinciden, desaparece una tabla creada después y antes se guarda otra copia.
- Sin la confirmación, con una copia a medias, con un fichero que no existe o con otra base de destino, no se cambia nada.
- El contenedor de MySQL se recreó para montar los scripts. Los datos siguen en su volumen.
