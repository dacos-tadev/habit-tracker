@php
    use App\Domain\DayState;

    $signs = ['done' => 'check', 'missed' => 'x', 'off' => 'minus', 'pending' => 'circle-dashed'];
    $monthName = gmdate('F Y', strtotime("{$calendar->month}-01 UTC"));
    // Huecos hasta el día de la semana en que empieza el mes, con el lunes primero.
    $blanks = gmdate('N', strtotime("{$calendar->month}-01 UTC")) - 1;
    $weeks = array_chunk([...array_fill(0, $blanks, null), ...array_keys($calendar->days)], 7);
@endphp
<x-layout :title="$habit->name" script="/js/habit.js">
    <header class="page-head">
        <a class="back" href="{{ route('today', [], false) }}"><x-icon name="chevron-left" />Today</a>
        <h1>{{ $habit->name }}</h1>
        <p class="streak" aria-live="polite" aria-atomic="true">
            Streak <span data-current>{{ $streaks->current }}</span>
            · Best <span data-best>{{ $streaks->best }}</span>
        </p>
    </header>

    <main data-today="{{ $today }}" data-timezone="{{ $timezone }}">
        <section class="calendar" aria-labelledby="month">
            <div class="months">
                <h2 id="month">{{ $monthName }}</h2>
                <div class="actions">
                    @foreach (['chevron-left' => [$calendar->previous, 'Previous month'], 'chevron-right' => [$calendar->next, 'Next month']] as $arrow => [$month, $label])
                        @if ($month)
                            <a href="{{ route('habits.show', [$habit, 'month' => $month], false) }}" aria-label="{{ $label }}">
                                <x-icon :name="$arrow" />
                            </a>
                        @else
                            {{-- Hueco del mismo tamaño: la flecha que queda no cambia de sitio. --}}
                            <span></span>
                        @endif
                    @endforeach
                </div>
            </div>

            <table aria-labelledby="month">
                <thead>
                    <tr>
                        @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $weekday)
                            <th scope="col" abbr="{{ $weekday }}">
                                <span aria-hidden="true">{{ substr($weekday, 0, 2) }}</span>
                                <span class="visually-hidden">{{ $weekday }}</span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($weeks as $week)
                        <tr>
                            @foreach ($week as $date)
                                @if ($date === null)
                                    <td></td>
                                @else
                                    @php($state = $calendar->days[$date])
                                    <td data-date="{{ $date }}" data-state="{{ $state->value }}" @if ($date === $today) aria-current="date" @endif>
                                        @if (isset($calendar->markable[$date]))
                                            @php($unmarked = $signs[$calendar->markable[$date]->value] ?? null)
                                            <button
                                                type="button"
                                                class="day"
                                                aria-label="Done: {{ gmdate('l j F', strtotime("$date UTC")) }}"
                                                aria-pressed="{{ $state === DayState::Done ? 'true' : 'false' }}"
                                                data-url="{{ route('completions.store', [$habit, $date], false) }}"
                                                data-day="{{ $date }}"
                                            >
                                                {{ (int) substr($date, 8) }}
                                                <span class="yes"><x-icon name="check" /></span>
                                                <span class="no">@if ($unmarked)<x-icon :name="$unmarked" />@endif</span>
                                            </button>
                                        @else
                                            <span class="day">
                                                {{ (int) substr($date, 8) }}
                                                @isset($signs[$state->value])
                                                    <x-icon :name="$signs[$state->value]" />
                                                @endisset
                                                <span class="visually-hidden">{{ $state->label() }}</span>
                                            </span>
                                        @endif
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <ul class="legend">
                @foreach ([DayState::Done, DayState::Missed, DayState::Off, DayState::Pending] as $state)
                    <li><x-icon :name="$signs[$state->value]" />{{ $state->label() }}</li>
                @endforeach
            </ul>

            @foreach (array_keys($calendar->markable) as $date)
                <p class="card-alert" role="alert" data-alert="{{ $date }}" data-label="{{ gmdate('j F', strtotime("$date UTC")) }}"></p>
            @endforeach

            @if ($calendar->markable !== [])
                <p class="note">
                    Tap an outlined day to correct it. You can change today and the last 7 days.
                    @if ($frequency->isMonthly())
                        Only one day a month.
                    @endif
                </p>
            @endif

            @unless ($hasCompletions)
                <p class="note" data-nothing>Nothing marked yet.</p>
            @endunless
        </section>

        @php($failed = $errors->getBag("habit{$habit->id}")->any())
        <details class="edit" @if ($failed) open @endif>
            <summary>Edit habit</summary>
            <x-habit-edit :habit="$habit" :frequency="$frequency" />
        </details>

        <button type="button" class="danger" data-open="delete-habit" aria-haspopup="dialog">Delete habit…</button>

        <dialog id="delete-habit" aria-labelledby="delete-habit-title" aria-describedby="delete-habit-note">
            <h2 id="delete-habit-title">Delete “{{ $habit->name }}”?</h2>
            <p id="delete-habit-note">Its history will be lost. This cannot be undone.</p>
            <form method="post" action="{{ route('habits.destroy', $habit, false) }}" data-busy="Deleting…">
                @csrf
                @method('DELETE')
                <button type="submit" class="danger solid">Delete habit</button>
            </form>
            <form method="dialog">
                {{-- El foco empieza en la salida: un Enter de más no borra nada. --}}
                <button class="quiet" autofocus>Cancel</button>
            </form>
        </dialog>

        @include('type-change-dialog')
    </main>
</x-layout>
