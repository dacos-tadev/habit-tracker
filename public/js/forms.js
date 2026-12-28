// Rellena la zona horaria del navegador y muestra el estado de carga al enviar un formulario.
for (const input of document.querySelectorAll('input[data-timezone]')) {
    /** @type {HTMLInputElement} */ (input).value = Intl.DateTimeFormat().resolvedOptions().timeZone ?? '';
}

/**
 * El estado de carga de un formulario. Today lo pide también para los que crea al abrir una tarjeta.
 *
 * @param {Element} form
 */
export function showBusy(form) {
    const button = /** @type {HTMLButtonElement} */ (form.querySelector('button[type="submit"]'));
    const label = button.textContent;

    form.addEventListener('submit', () => {
        button.disabled = true;
        button.textContent = form.getAttribute('data-busy');
    });

    // Al volver con el botón «atrás», el navegador restaura la página tal como se quedó.
    window.addEventListener('pageshow', () => {
        button.disabled = false;
        button.textContent = label;
    });
}

for (const form of document.querySelectorAll('form[data-busy]')) showBusy(form);
