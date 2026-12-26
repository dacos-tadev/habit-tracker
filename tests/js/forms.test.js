import assert from 'node:assert/strict';
import { test } from 'node:test';

test('the time zone field is filled with the one of the browser', async () => {
    process.env.TZ = 'Asia/Tokyo';
    const input = { value: '' };
    // No hay DOM en Node: basta con lo que forms.js le pide a la página de registro.
    globalThis.document = /** @type {any} */ ({
        querySelectorAll: (/** @type {string} */ selector) => (selector === 'input[data-timezone]' ? [input] : []),
    });

    await import('../../public/js/forms.js');

    assert.equal(input.value, 'Asia/Tokyo');
});
