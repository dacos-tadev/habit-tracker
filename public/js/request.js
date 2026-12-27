// Todas las peticiones de la interfaz salen de aquí, con el token CSRF: sin él, la petición
// funciona en localhost y falla en el móvil.

/**
 * @param {'PUT' | 'DELETE'} method
 * @param {string} url
 * @returns {Promise<Response>}
 */
export async function send(method, url) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    const response = await fetch(url, {
        method,
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token },
        signal: AbortSignal.timeout(10_000),
    });

    // Sesión caducada: al recargar, la página lleva a la entrada.
    if (response.status === 401 || response.status === 419) {
        location.reload();
    }

    return response;
}
