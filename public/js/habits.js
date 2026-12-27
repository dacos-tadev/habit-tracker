// «Atrás» puede restaurar la lista tal como se quedó, también después de cerrar la sesión: no-store
// no garantiza que el navegador no la guarde.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) location.reload();
});
