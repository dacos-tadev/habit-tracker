import { showStreaks, toggle } from './completion.js';
import { watchDay } from './day.js';
import { send } from './request.js';

for (const button of document.querySelectorAll('button[data-url]')) {
    const card = /** @type {HTMLElement} */ (button.closest('.habit'));
    // Cada tarjeta con su aviso: tocar un hábito no borra el fallo de otro.
    const alert = /** @type {HTMLElement} */ (card.querySelector('[data-alert]'));
    button.addEventListener('click', () =>
        toggle(
            /** @type {HTMLElement} */ (button),
            send,
            (message) => (alert.textContent = message),
            showStreaks(card),
        ),
    );
}

// La edición rápida se despliega dentro de su tarjeta.
for (const opener of document.querySelectorAll('button[aria-controls]')) {
    const panel = /** @type {HTMLElement} */ (document.getElementById(opener.getAttribute('aria-controls') ?? ''));
    opener.addEventListener('click', () => {
        panel.hidden = !panel.hidden;
        opener.setAttribute('aria-expanded', String(!panel.hidden));
    });
}

for (const opener of document.querySelectorAll('[data-open]')) {
    const dialog = /** @type {HTMLDialogElement} */ (document.getElementById(opener.getAttribute('data-open') ?? ''));
    opener.addEventListener('click', () => dialog.showModal());
}

// El servidor devolvió un error del formulario: se vuelve a abrir para leerlo.
/** @type {HTMLDialogElement | null} */ (document.querySelector('dialog[data-autoopen]'))?.showModal();

// Lo último: con una zona horaria que el navegador no conoce, lanza un error, y el resto de la
// página ya funciona.
const { today, timezone } = /** @type {HTMLElement} */ (document.querySelector('main')).dataset;
watchDay(/** @type {string} */ (today), /** @type {string} */ (timezone));
