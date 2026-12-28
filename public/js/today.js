import { showStreaks, toggle } from './completion.js';
import { watchDay } from './day.js';
import './dialogs.js';
import { showBusy } from './forms.js';
import { send } from './request.js';

// La pone watchDay al final; hasta entonces no hay día que comprobar.
let dayChanged = () => false;

for (const button of document.querySelectorAll('button[data-url]')) {
    const card = /** @type {HTMLElement} */ (button.closest('.habit'));
    // Cada tarjeta con su aviso: tocar un hábito no borra el fallo de otro.
    const alert = /** @type {HTMLElement} */ (card.querySelector('[data-alert]'));
    button.addEventListener('click', () => {
        if (dayChanged()) return;
        toggle(
            /** @type {HTMLElement} */ (button),
            send,
            (message) => (alert.textContent = message),
            showStreaks(card),
        );
    });
}

const template = /** @type {HTMLTemplateElement | null} */ (document.getElementById('edit-form'));

/**
 * El formulario de la página, relleno con los datos de la tarjeta.
 *
 * @param {HTMLElement} panel
 */
function addForm(panel) {
    const form = /** @type {HTMLFormElement} */ (template?.content.firstElementChild?.cloneNode(true));
    const { action, name, frequency } = panel.dataset;
    const field = /** @type {HTMLInputElement} */ (form.querySelector('[name="habit_name"]'));

    form.setAttribute('action', /** @type {string} */ (action));
    field.value = /** @type {string} */ (name);
    // Varias tarjetas pueden estar abiertas: cada campo necesita su propio id.
    field.id = `${panel.id}-name`;
    /** @type {HTMLLabelElement} */ (form.querySelector('label')).htmlFor = field.id;
    /** @type {HTMLInputElement} */ (form.querySelector('[name="loaded"]')).value = /** @type {string} */ (frequency);
    const monthly = frequency === 'monthly';
    /** @type {HTMLInputElement} */ (form.querySelector(`[name="type"][value="${monthly ? 'monthly' : 'weekly'}"]`)).checked = true;
    // Los días de uno mensual se quedan todos marcados, por si pasa a semanal.
    const days = /** @type {string} */ (frequency).split(',');
    for (const day of /** @type {NodeListOf<HTMLInputElement>} */ (form.querySelectorAll('[name="days[]"]'))) {
        day.checked = monthly || days.includes(day.value);
    }

    panel.prepend(form);
    showBusy(form);
}

// La edición rápida se despliega dentro de su tarjeta.
for (const opener of document.querySelectorAll('button[aria-controls]')) {
    const panel = /** @type {HTMLElement} */ (document.getElementById(opener.getAttribute('aria-controls') ?? ''));
    opener.addEventListener('click', () => {
        if (!panel.querySelector('form')) addForm(panel);
        panel.hidden = !panel.hidden;
        opener.setAttribute('aria-expanded', String(!panel.hidden));
    });
}

// El servidor devolvió un error del formulario: se vuelve a abrir para leerlo.
/** @type {HTMLDialogElement | null} */ (document.querySelector('dialog[data-autoopen]'))?.showModal();

// Lo último: con una zona horaria que el navegador no conoce, lanza un error, y el resto de la
// página ya funciona.
const { today, timezone } = /** @type {HTMLElement} */ (document.querySelector('main')).dataset;
dayChanged = watchDay(/** @type {string} */ (today), /** @type {string} */ (timezone));
