import assert from 'node:assert/strict';
import { test } from 'node:test';
import { send } from '../../public/js/request.js';

/** @param {number} status */
function page(status) {
    const seen = { url: '', method: '', headers: /** @type {Record<string, string>} */ ({}), reloads: 0 };
    globalThis.document = /** @type {any} */ ({ querySelector: () => ({ getAttribute: () => 'the-token' }) });
    globalThis.location = /** @type {any} */ ({ reload: () => seen.reloads++ });
    globalThis.fetch = /** @type {any} */ (
        async (/** @type {string} */ url, /** @type {any} */ options) => {
            Object.assign(seen, { url, method: options.method, headers: options.headers });

            return { status };
        }
    );

    return seen;
}

test('every request carries the CSRF token', async () => {
    const seen = page(204);

    await send('PUT', '/habits/1/completions/2026-03-10');

    assert.equal(seen.method, 'PUT');
    assert.equal(seen.headers['X-CSRF-TOKEN'], 'the-token');
    assert.equal(seen.headers.Accept, 'application/json');
    assert.equal(seen.reloads, 0);
});

for (const status of [401, 419]) {
    test(`an expired session (${status}) reloads the page, which leads to the login`, async () => {
        const seen = page(status);

        await send('PUT', '/x');

        assert.equal(seen.reloads, 1);
    });
}
