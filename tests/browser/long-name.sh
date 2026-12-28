#!/bin/sh
# Today no saca nada de la pantalla a 320, 390 y 1280 px con un nombre de 100 caracteres sin espacios.
# A tamaño normal, la barra y la tarjeta caben en una fila. Con la letra grande a 320 px, además, un nombre corto cabe en una línea y el botón "+" sigue redondo.
# Se ejecuta en el ordenador, con Docker y agent-browser:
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
# Ancho, tamaño de letra de la raíz y nombre corto (vacío: el de 100 caracteres).
check() {
    agent-browser --session "$session" set viewport "$1" 844 > /dev/null
    result=$(agent-browser --session "$session" eval "(() => {
        document.documentElement.style.fontSize = '$2px';
        const title = document.querySelector('.habit h2 span');
        // La tarjeta se mide con la edición rápida abierta. El módulo que la rellena no carga en un
        // fichero suelto: se pone el formulario de la plantilla.
        const panel = document.querySelector('.quick-edit');
        if (!panel.querySelector('form')) panel.prepend(document.querySelector('template').content.cloneNode(true));
        panel.hidden = false;
        title.textContent = '$3' || 'W'.repeat(100);
        document.querySelector('.card-alert').textContent = 'The server did not respond. Reload the page to check if the change was saved.';
        const width = document.documentElement.clientWidth;
        const scroll = document.documentElement.scrollWidth;
        const out = ['.habit h2', '.streak', '.card-alert', '.quick-edit input[type=text]', '.days', '.quick-edit button', '.quick-edit a', 'button.check', 'a.icon', 'button.icon', 'button.quiet'].filter((selector) => {
            const box = document.querySelector(selector).getBoundingClientRect();
            return box.width === 0 || box.left < 0 || box.right > width;
        });
        const plus = document.querySelector('button.icon');
        if (plus.offsetWidth !== plus.offsetHeight) out.push('plus-not-round');
        const rect = (selector) => document.querySelector(selector).getBoundingClientRect();
        if ($2 === 16 && rect('button.check').top >= rect('.about').bottom) out.push('card-wrapped');
        if ($2 === 16 && rect('.actions').top >= rect('.topbar h1').bottom) out.push('topbar-wrapped');
        if ('$3' && title.offsetHeight > 1.5 * parseFloat(getComputedStyle(title).lineHeight)) out.push('name-split');
        return (scroll <= width && out.length === 0 ? 'OK' : 'FAIL') + ' page=' + scroll + ' out=' + out.join(',');
    })()")
    echo "${1}px, letra ${2}px, ${3:-nombre largo}: $result"
    case $result in *OK*) ;; *) failed=1 ;; esac
}

check 320 16 ''
check 390 16 ''
check 1280 16 ''
check 320 32 ''
check 320 24 Read
check 320 32 Read

exit $failed
