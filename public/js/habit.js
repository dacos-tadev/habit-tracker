import { watchDay } from './day.js';

const { today, timezone } = /** @type {HTMLElement} */ (document.querySelector('main')).dataset;
watchDay(/** @type {string} */ (today), /** @type {string} */ (timezone));
