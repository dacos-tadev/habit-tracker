#!/bin/sh
# Un nombre de 100 caracteres sin espacios no saca nada de la pantalla a 320, 390 y 1280 px.
# Se ejecuta en el ordenador, desde la raíz del proyecto, con Docker y agent-browser:
#   sh tests/browser/long-name.sh
set -eu
cd "$(dirname "$0")/../.."

page=storage/framework/testing/long-name.html
mkdir -p storage/framework/testing
# Sin servidor de base de datos: si algún día la vista hace una consulta, falla en vez de leer la real.
docker compose run --rm -T --no-deps -e DB_HOST=none -e DB_URL= app php tests/browser/long-name.php > "$page"

# En Git Bash, pwd -W da la ruta de Windows que entiende el navegador.
root=$(pwd -W 2>/dev/null || pwd)
session=long-name
trap 'agent-browser --session "$session" close > /dev/null' EXIT
agent-browser --session "$session" --allow-file-access open "file:///${root#/}/$page" > /dev/null

failed=0
for width in 320 390 1280; do
    agent-browser --session "$session" set viewport "$width" 844 > /dev/null
    result=$(agent-browser --session "$session" eval "(() => {
        const width = document.documentElement.clientWidth;
        const scroll = document.documentElement.scrollWidth;
        const out = ['.habit h2', '.streak', 'button.check'].filter((selector) => {
            const box = document.querySelector(selector).getBoundingClientRect();
            return box.width === 0 || box.left < 0 || box.right > width;
        });
        return (scroll <= width && out.length === 0 ? 'OK' : 'FAIL') + ' page=' + scroll + ' out=' + out.join(',');
    })()")
    echo "${width}px: $result"
    case $result in *OK*) ;; *) failed=1 ;; esac
done

exit $failed
