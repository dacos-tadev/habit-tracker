<?php

use App\Http\Controllers\CompletionController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\TodayController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', TodayController::class)->name('today');
    Route::post('/habits', [HabitController::class, 'store'])->name('habits.store');

    Route::controller(CompletionController::class)
        ->prefix('habits/{habit}/completions/{date}')
        ->whereNumber('habit')
        ->where(['date' => '\d{4}-\d{2}-\d{2}'])
        ->group(function () {
            Route::put('/', 'store')->name('completions.store');
            Route::delete('/', 'destroy')->name('completions.destroy');
        });
});
