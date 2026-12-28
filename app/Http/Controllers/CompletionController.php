<?php

namespace App\Http\Controllers;

use App\Domain\Streaks;
use App\Models\Completion;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;

class CompletionController
{
    public function store(#[CurrentUser] User $user, Habit $habit, string $date): JsonResponse
    {
        $today = $user->today();

        return $this->answer($habit->markDone($date, $today), $habit, $today);
    }

    public function destroy(#[CurrentUser] User $user, Habit $habit, string $date): JsonResponse
    {
        $today = $user->today();

        return $this->answer($habit->markNotDone($date, $today), $habit, $today);
    }

    /**
     * Las rachas nuevas, calculadas hasta hoy sea cual sea el día que se ha escrito.
     */
    private function answer(bool $saved, Habit $habit, string $today): JsonResponse
    {
        abort_unless($saved, 422, 'This day can no longer be marked. Reload the page.');

        return response()->json(Streaks::of($habit->timeline(), Completion::datesOf($habit->id), $today));
    }
}
