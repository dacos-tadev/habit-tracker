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

        return view('today', [
            'today' => $today,
            'timezone' => $user->timezone,
            'hasHabits' => $habits->isNotEmpty(),
            'cards' => $habits
                ->map(function (Habit $habit) use ($done, $today) {
                    $timeline = $habit->timeline();
                    if (! $timeline->isDue($today)) {
                        return null;
                    }
                    $dates = $done[$habit->id] ?? [];

                    return [
                        'habit' => $habit,
                        'frequency' => $timeline->latest(),
                        'done' => in_array($today, $dates, true),
                        'streaks' => Streaks::of($timeline, $dates, $today),
                    ];
                })
                ->filter(),
        ]);
    }
}
