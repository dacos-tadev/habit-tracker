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
        // Una sola consulta para todas las marcas, sin un modelo por cada una y agrupadas a mano:
        // con años de historial, las colecciones de Laravel se notan.
        $done = [];
        foreach (Completion::query()->whereIn('habit_id', $habits->modelKeys())->toBase()->get(['habit_id', 'date']) as $row) {
            $done[$row->habit_id][] = $row->date;
        }

        return view('today', [
            'today' => $today,
            'timezone' => $user->timezone,
            'hasHabits' => $habits->isNotEmpty(),
            'cards' => $habits
                ->filter(fn (Habit $habit) => $habit->timeline()->isDue($today))
                ->map(function (Habit $habit) use ($done, $today) {
                    $dates = $done[$habit->id] ?? [];

                    return [
                        'habit' => $habit,
                        'done' => in_array($today, $dates, true),
                        'streaks' => $habit->streaks($dates, $today),
                    ];
                }),
        ]);
    }
}
