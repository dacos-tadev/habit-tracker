<?php

namespace App\Http\Controllers;

use App\Domain\Calendar;
use App\Domain\Frequency;
use App\Domain\Streaks;
use App\Models\Completion;
use App\Models\Habit;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HabitController
{
    private const FREQUENCY_MESSAGES = [
        'days.required' => 'Choose at least one day.',
        'days.required_if' => 'Choose at least one day.',
    ];

    public function index(#[CurrentUser] User $user): View
    {
        return view('habits', ['habits' => $user->habits()->orderBy('id')->get()]);
    }

    public function show(Request $request, #[CurrentUser] User $user, Habit $habit): View
    {
        $today = $user->today();
        $done = Completion::datesOf($habit->id);

        $timeline = $habit->timeline();

        return view('habit', [
            'habit' => $habit,
            'frequency' => $timeline->latest(),
            // Lo que vale hoy: el formulario enseña la última, que puede empezar mañana.
            'monthly' => $timeline->typeOn($today)['monthly'],
            'today' => $today,
            'timezone' => $user->timezone,
            'streaks' => Streaks::of($timeline, $done, $today),
            'calendar' => Calendar::of($timeline, $done, $today, $request->query('month')),
            'hasCompletions' => $done !== [],
        ]);
    }

    public function store(Request $request, #[CurrentUser] User $user): RedirectResponse
    {
        // Sin abrir «More options», o sin enviar la frecuencia, toca todos los días.
        $data = $request->validate(
            ['name' => ['required', 'string', 'max:100'], ...$this->frequencyRules('required_if:type,weekly')],
            self::FREQUENCY_MESSAGES,
            ['days.*' => 'day'],
        );

        $user->addHabit($data['name'], $this->frequency($data));

        return to_route('today');
    }

    public function update(Request $request, #[CurrentUser] User $user, Habit $habit): RedirectResponse
    {
        // Los errores van en una bolsa propia del hábito: se enseñan en su tarjeta, no en la de otro.
        $data = $request->validateWithBag("habit{$habit->id}", [
            'habit_name' => ['required', 'string', 'max:100'],
            // Se guarda en la sesión y lo repite el aviso de cambio de tipo: solo puede ser texto.
            'loaded' => ['nullable', 'string'],
            ...$this->frequencyRules('required'),
        ], self::FREQUENCY_MESSAGES, ['habit_name' => 'name', 'days.*' => 'day']);

        $frequency = $this->frequency($data);
        // Los días tal como se cargaron no son un cambio: en otro dispositivo pueden ser ya otros.
        $changed = $request->input('loaded') !== $frequency->code();

        $today = $user->today();
        $unconfirmed = $habit->edit($data['habit_name'], $changed ? $frequency : null, $today, $request->boolean('confirm_type_change'));

        if ($unconfirmed === null) {
            return back();
        }

        // Nada guardado: la página vuelve con el aviso, que repite el envío ya confirmado.
        return back()->with('type-change', [
            'habit' => $habit->id,
            'name' => $data['habit_name'],
            'frequency' => $frequency->code(),
            'loaded' => $request->input('loaded'),
            'tomorrow' => $unconfirmed !== $today,
        ]);
    }

    public function destroy(Habit $habit): RedirectResponse
    {
        // Sus frecuencias y sus marcas se borran en cascada, en la base.
        $habit->delete();

        return to_route('today');
    }

    /**
     * El tipo y los días. Los de un hábito mensual no cuentan: el formulario los envía igual.
     *
     * @return array<string, list<string>>
     */
    private function frequencyRules(string $daysRequired): array
    {
        return [
            'type' => ['sometimes', 'in:weekly,monthly'],
            'days' => ['exclude_if:type,monthly', $daysRequired, 'array'],
            'days.*' => ['integer', 'between:1,7'],
        ];
    }

    /**
     * @param  array<string, mixed>  $data  Lo validado con frequencyRules().
     */
    private function frequency(array $data): Frequency
    {
        return ($data['type'] ?? null) === 'monthly'
            ? Frequency::monthly()
            : new Frequency(array_map(intval(...), $data['days'] ?? Frequency::EVERY_DAY));
    }
}
