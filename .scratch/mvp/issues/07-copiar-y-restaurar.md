# 07: Copiar y restaurar la base de datos

**What to build:** Un comando guarda una copia de la base de datos real y otro la restaura, para no perder el historial al aplicar migraciones o por un error.

**Blocked by:** 01 (Laravel en Docker con las cuatro comprobaciones)

**Status:** ready-for-agent

**Sprint:** 2

**Historias de `docs/SPEC.md`:** 70

- [ ] La copia queda en una carpeta del ordenador que Git ignora, con la fecha en el nombre.
- [ ] La restauración se prueba en una base de datos distinta de la real, y los datos recuperados coinciden con los originales.
- [ ] Restaurar sobre la base real pide confirmación.
- [ ] Los dos comandos y cuándo usarlos están en `docs/PROJECT.md`.
