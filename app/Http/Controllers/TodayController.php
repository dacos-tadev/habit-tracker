<?php

namespace App\Http\Controllers;

use App\Domain\Streaks;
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
        $done = Completion::datesByHabit($habits->modelKeys());

        $cards = $habits
            ->map(function (Habit $habit) use ($done, $today) {
                $timeline = $habit->timeline();
                if (! $timeline->isDue($today)) {
                    return null;
                }
                $dates = $done[$habit->id] ?? [];
                // Uno mensual sigue hecho todo el mes, con la marca del día en que se cumplió.
                $month = $timeline->monthOf($today);
                [$from, $to] = $month ?? [$today, $today];
                $doneOn = array_values(array_filter($dates, fn (string $date) => $date >= $from && $date <= $to))[0] ?? null;

                return [
                    'habit' => $habit,
                    'frequency' => $timeline->latest(),
                    'monthly' => $month !== null,
                    'done' => $doneOn !== null,
                    // El día que se marca o se desmarca con el botón.
                    'date' => $doneOn ?? $today,
                    // Fuera de los días que se corrigen, ya no se puede desmarcar.
                    'locked' => $doneOn !== null && ! in_array($doneOn, $timeline->markableDates($today), true),
                    'streaks' => Streaks::of($timeline, $dates, $today),
                ];
            })
            ->filter();
        [$monthly, $daily] = $cards->partition('monthly');

        return view('today', [
            'today' => $today,
            'timezone' => $user->timezone,
            'hasHabits' => $habits->isNotEmpty(),
            'daily' => $daily,
            'monthly' => $monthly,
        ]);
    }
}
