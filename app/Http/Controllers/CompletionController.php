<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\Response;

class CompletionController
{
    public function store(#[CurrentUser] User $user, string $habit, string $date): Response
    {
        $this->markable($user, $habit, $date)->markDone($date);

        return response()->noContent();
    }

    public function destroy(#[CurrentUser] User $user, string $habit, string $date): Response
    {
        $this->markable($user, $habit, $date)->markNotDone($date);

        return response()->noContent();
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
