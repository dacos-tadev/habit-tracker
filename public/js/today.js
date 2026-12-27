import { toggle } from './completion.js';
import { watchDay } from './day.js';
import { send } from './request.js';

const { today, timezone } = /** @type {HTMLElement} */ (document.querySelector('main')).dataset;
watchDay(/** @type {string} */ (today), /** @type {string} */ (timezone));

const alert = /** @type {HTMLElement} */ (document.querySelector('[data-alert]'));

for (const button of document.querySelectorAll('button[data-url]')) {
    const card = /** @type {HTMLElement} */ (button.closest('.habit'));
    button.addEventListener('click', () =>
        toggle(
            /** @type {HTMLElement} */ (button),
            send,
            (message) => (alert.textContent = message),
            ({ current, best }) => {
                /** @type {HTMLElement} */ (card.querySelector('[data-current]')).textContent = String(current);
                /** @type {HTMLElement} */ (card.querySelector('[data-best]')).textContent = String(best);
            },
        ),
    );
}

for (const opener of document.querySelectorAll('[data-open]')) {
    const dialog = /** @type {HTMLDialogElement} */ (document.getElementById(opener.getAttribute('data-open') ?? ''));
    opener.addEventListener('click', () => dialog.showModal());
}

// El servidor devolvió un error del formulario: se vuelve a abrir para leerlo.
/** @type {HTMLDialogElement | null} */ (document.querySelector('dialog[data-autoopen]'))?.showModal();
