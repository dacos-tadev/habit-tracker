<?php

namespace App\Http\Controllers;

use App\Models\Completion;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\View\View;

class TodayController
{
    public function __invoke(#[CurrentUser] User $user): View
    {
        $today = $user->today();
        $habits = $user->habits()->with('frequencies')->orderBy('id')->get();
        // Una sola consulta para todas las marcas, y sin crear un modelo por cada una.
        $done = Completion::query()->whereIn('habit_id', $habits->modelKeys())->toBase()->get(['habit_id', 'date'])
            ->groupBy('habit_id');

        return view('today', [
            'today' => $today,
            'hasHabits' => $habits->isNotEmpty(),
            'cards' => $habits
                ->filter(fn (Habit $habit) => $habit->timeline()->isDue($today))
                ->map(function (Habit $habit) use ($done, $today) {
                    /** @var list<string> $dates */
                    $dates = $done->get($habit->id)?->pluck('date')->all() ?? [];

                    return [
                        'habit' => $habit,
                        'done' => in_array($today, $dates, true),
                        'streaks' => $habit->streaks($dates, $today),
                    ];
                }),
        ]);
    }
}
