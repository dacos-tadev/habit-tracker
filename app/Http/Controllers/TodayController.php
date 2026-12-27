<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\View\View;

class TodayController
{
    public function __invoke(#[CurrentUser] User $user): View
    {
        $today = $user->today();
        $habits = $user->habits()
            ->with(['frequencies', 'completions' => fn ($query) => $query->where('date', $today)])
            ->orderBy('id')
            ->get();

        return view('today', [
            'today' => $today,
            'hasHabits' => $habits->isNotEmpty(),
            'habits' => $habits->filter(fn (Habit $habit) => $habit->timeline()->isDue($today)),
        ]);
    }
}
