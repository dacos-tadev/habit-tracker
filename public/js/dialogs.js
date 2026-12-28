// Abre los diálogos. Cerrar con Escape y devolver el foco lo hace el navegador.
for (const opener of document.querySelectorAll('[data-open]')) {
    const dialog = /** @type {HTMLDialogElement} */ (document.getElementById(opener.getAttribute('data-open') ?? ''));
    opener.addEventListener('click', () => dialog.showModal());
}

// El servidor lo devuelve abierto: con un error del formulario, o para confirmar un cambio.
/** @type {HTMLDialogElement | null} */ (document.querySelector('dialog[data-autoopen]'))?.showModal();
