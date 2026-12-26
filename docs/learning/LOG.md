# LOG de aprendizaje

Registro de lo que se decide y se aprende en cada fase. La skill `/cierre` añade una entrada al final con `>>`; las entradas de fases ya cerradas no se tocan.

Cada entrada lleva una cabecera de nivel 2 con la fecha, la fase y el ticket, y debajo estas líneas, en prosa completa:

- `D:` la decisión y la alternativa descartada.
- `C:` el concepto que hay detrás.
- `E:` el error y la lección.
- `R:` una o varias etiquetas de `~/.claude/workflow/roadmap.txt`.

## 2026-12-26 · define · Definición del proyecto
D: Usamos Laravel con Fortify y Socialite en lugar de PHP sin framework, porque el MVP incluye verificación del email, recuperación de contraseña y entrada con Google.
C: En OAuth, el proveedor devuelve al usuario a una URL registrada de antemano; Google exige HTTPS y rechaza las IP, salvo en localhost.
E: Git firmaba los commits con el Gmail personal y el repositorio iba a ser público; la lección es revisar la autoría antes de la primera subida.
R: PREREQ DEVELOPMENT-TOOLS
