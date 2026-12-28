<?php

use App\Http\Controllers\CompletionController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\TodayController;
use Illuminate\Support\Facades\Route;

// Un hábito se busca siempre entre los del usuario conectado: uno ajeno responde 404, sin que cada
// acción tenga que acordarse.
Route::bind('habit', fn (string $id) => request()->user()->habits()->findOrFail($id));

// no-store: «atrás» no debe enseñar una copia vieja, ni los hábitos después de cerrar la sesión.
Route::middleware(['auth', 'verified', 'cache.headers:no_store'])->group(function () {
    Route::get('/', TodayController::class)->name('today');
    Route::get('/habits', [HabitController::class, 'index'])->name('habits.index');
    Route::post('/habits', [HabitController::class, 'store'])->name('habits.store');
    Route::get('/habits/{habit}', [HabitController::class, 'show'])->whereNumber('habit')->name('habits.show');
    Route::put('/habits/{habit}', [HabitController::class, 'update'])->whereNumber('habit')->name('habits.update');
    Route::delete('/habits/{habit}', [HabitController::class, 'destroy'])->whereNumber('habit')->name('habits.destroy');

    Route::controller(CompletionController::class)
        ->prefix('habits/{habit}/completions/{date}')
        ->whereNumber('habit')
        ->where(['date' => '\d{4}-\d{2}-\d{2}'])
        ->group(function () {
            Route::put('/', 'store')->name('completions.store');
            Route::delete('/', 'destroy')->name('completions.destroy');
        });
});
