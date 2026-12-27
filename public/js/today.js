import { toggle } from './completion.js';
import { send } from './request.js';

const alert = /** @type {HTMLElement} */ (document.querySelector('[data-alert]'));

for (const button of document.querySelectorAll('button[data-url]')) {
    button.addEventListener('click', () =>
        toggle(/** @type {HTMLElement} */ (button), send, (message) => (alert.textContent = message)),
    );
}

for (const opener of document.querySelectorAll('[data-open]')) {
    const dialog = /** @type {HTMLDialogElement} */ (document.getElementById(opener.getAttribute('data-open') ?? ''));
    opener.addEventListener('click', () => dialog.showModal());
}

// El servidor devolvió un error del formulario: se vuelve a abrir para leerlo.
/** @type {HTMLDialogElement | null} */ (document.querySelector('dialog[data-autoopen]'))?.showModal();
