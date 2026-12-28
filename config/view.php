<?php

// Cada usuario compila las vistas en su propia carpeta. Con una compartida, una vista compilada como
// root (por ejemplo, con `view:cache`) dejaba a Apache sin poder actualizarla, porque solo el dueño
// de un fichero puede cambiarle la fecha, y las páginas respondían 500.
return [
    'compiled' => env('VIEW_COMPILED_PATH', storage_path('framework/views')).'/'.posix_geteuid(),
];
