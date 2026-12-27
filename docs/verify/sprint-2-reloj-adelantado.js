/* global window */
// Prueba de VERIFY del sprint 2 (criterio 7): el reloj del navegador va siempre un día adelantado.
// Se carga con: agent-browser --init-script docs/verify/sprint-2-reloj-adelantado.js
(function () {
    var R = Date;
    window.Date = class extends R {
        constructor(...a) { if (a.length === 0) { super(R.now() + 864e5); } else { super(...a); } }
        static now() { return R.now() + 864e5; }
    };
})();
