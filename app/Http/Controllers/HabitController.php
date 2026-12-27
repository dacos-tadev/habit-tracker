<?php

namespace App\Http\Controllers;

use App\Domain\Calendar;
use App\Models\Completion;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HabitController
{
    public function index(#[CurrentUser] User $user): View
    {
        return view('habits', ['habits' => $user->habits()->orderBy('id')->get()]);
    }

    public function show(Request $request, #[CurrentUser] User $user, string $habit): View
    {
        // El hábito se busca entre los del usuario: uno ajeno responde 404.
        $model = $user->habits()->with('frequencies')->findOrFail($habit);
        $today = $user->today();
        $done = Completion::datesByHabit([$model->id])[$model->id] ?? [];

        return view('habit', [
            'habit' => $model,
            'today' => $today,
            'timezone' => $user->timezone,
            'streaks' => $model->streaks($done, $today),
            'calendar' => Calendar::of($model->timeline(), $done, $today, $request->query('month')),
            'hasCompletions' => $done !== [],
        ]);
    }

    public function store(Request $request, #[CurrentUser] User $user): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);

        $user->addHabit($data['name']);

        return to_route('today');
    }
}
