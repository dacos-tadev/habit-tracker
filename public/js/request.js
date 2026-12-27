// Todas las peticiones de la interfaz salen de aquí, con el token CSRF: sin él, la petición
// funciona en localhost y falla en el móvil.

const FAILED = 'Could not save. Check your connection and try again.';
// Sin respuesta no se sabe si el servidor llegó a guardarlo.
const UNANSWERED = 'The server did not respond. Reload the page to check if the change was saved.';

/**
 * @param {'PUT' | 'DELETE'} method
 * @param {string} url
 * @returns {Promise<any>} El JSON de la respuesta. Si no se guardó, lanza un error cuyo mensaje
 *   es para el usuario.
 */
export async function send(method, url) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    let message = FAILED;

    try {
        const response = await fetch(url, {
            method,
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token },
            signal: AbortSignal.timeout(10_000),
        });
        if (response.ok) return await response.json();

        // Sesión caducada: al recargar, la página lleva a la entrada.
        if (response.status === 401 || response.status === 419) location.reload();
        // El servidor explica por qué no admite el cambio.
        if (response.status === 422) message = (await response.json()).message;
    } catch (cause) {
        const unanswered = cause instanceof Error && cause.name === 'TimeoutError';
        throw new Error(unanswered ? UNANSWERED : FAILED, { cause });
    }

    throw new Error(message);
}
