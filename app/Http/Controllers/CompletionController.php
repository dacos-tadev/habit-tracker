<?php

namespace App\Http\Controllers;

use App\Models\Completion;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;

class CompletionController
{
    public function store(#[CurrentUser] User $user, string $habit, string $date): JsonResponse
    {
        // El hábito se busca entre los del usuario: uno ajeno responde 404.
        $model = $user->habits()->findOrFail($habit);
        $today = $user->today();

        return $this->answer($model->markDone($date, $today), $model, $today);
    }

    public function destroy(#[CurrentUser] User $user, string $habit, string $date): JsonResponse
    {
        $model = $user->habits()->findOrFail($habit);
        $today = $user->today();

        return $this->answer($model->markNotDone($date, $today), $model, $today);
    }

    /**
     * Las rachas nuevas, calculadas hasta hoy sea cual sea el día que se ha escrito.
     */
    private function answer(bool $saved, Habit $habit, string $today): JsonResponse
    {
        abort_unless($saved, 422, 'This day can no longer be marked. Reload the page.');

        $done = Completion::datesByHabit([$habit->id])[$habit->id] ?? [];

        return response()->json($habit->streaks($done, $today));
    }
}
