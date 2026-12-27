<?php

namespace App\Http\Controllers;

use App\Domain\Calendar;
use App\Domain\Frequency;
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

        $timeline = $model->timeline();

        return view('habit', [
            'habit' => $model,
            'frequency' => $timeline->latest(),
            'today' => $today,
            'timezone' => $user->timezone,
            'streaks' => $model->streaks($done, $today),
            'calendar' => Calendar::of($timeline, $done, $today, $request->query('month')),
            'hasCompletions' => $done !== [],
        ]);
    }

    public function store(Request $request, #[CurrentUser] User $user): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);

        $user->addHabit($data['name']);

        return to_route('today');
    }

    public function update(Request $request, #[CurrentUser] User $user, string $habit): RedirectResponse
    {
        $model = $user->habits()->findOrFail($habit);

        // Los errores van en una bolsa propia del hábito: se enseñan en su tarjeta, no en la de otro.
        $data = $request->validateWithBag("habit{$model->id}", [
            'habit_name' => ['required', 'string', 'max:100'],
            'days' => ['required', 'array'],
            'days.*' => ['integer', 'between:1,7'],
        ], ['days.required' => 'Choose at least one day.'], ['habit_name' => 'name', 'days.*' => 'day']);

        $model->update(['name' => $data['habit_name']]);
        $model->changeFrequency(new Frequency(array_map(intval(...), $data['days'])), $user->today());

        return back();
    }

    public function destroy(#[CurrentUser] User $user, string $habit): RedirectResponse
    {
        // Sus frecuencias y sus marcas se borran en cascada, en la base.
        $user->habits()->findOrFail($habit)->delete();

        return to_route('today');
    }
}
