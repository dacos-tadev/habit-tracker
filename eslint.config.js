import js from '@eslint/js';
import globals from 'globals';

export default [
    { ignores: ['vendor/**', 'node_modules/**', 'storage/**', 'coverage/**'] },
    js.configs.recommended,
    { files: ['public/js/**/*.js'], languageOptions: { globals: globals.browser } },
    { files: ['scripts/**/*.js', 'tests/js/**/*.js'], languageOptions: { globals: globals.node } },
];
