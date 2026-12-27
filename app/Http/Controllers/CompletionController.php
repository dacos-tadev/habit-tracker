<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;

class CompletionController
{
    public function store(#[CurrentUser] User $user, string $habit, string $date): JsonResponse
    {
        $habit = $this->markable($user, $habit, $date);
        $habit->markDone($date);

        return $this->streaks($habit, $date);
    }

    public function destroy(#[CurrentUser] User $user, string $habit, string $date): JsonResponse
    {
        $habit = $this->markable($user, $habit, $date);
        $habit->markNotDone($date);

        return $this->streaks($habit, $date);
    }

    private function streaks(Habit $habit, string $today): JsonResponse
    {
        /** @var list<string> $done */
        $done = $habit->completions()->pluck('date')->all();

        return response()->json($habit->streaks($done, $today));
    }

    /**
     * El hábito se busca entre los del usuario: uno ajeno responde 404.
     */
    private function markable(User $user, string $habit, string $date): Habit
    {
        $habit = $user->habits()->findOrFail($habit);

        abort_unless(
            $date === $user->today() && $habit->timeline()->isDue($date),
            422,
            'This day can no longer be marked. Reload the page.',
        );

        return $habit;
    }
}
