<x-layout title="Today" script="/js/today.js">
    <header class="topbar">
        <h1>Today</h1>
        <div class="actions">
            <a class="icon" href="{{ route('habits.index', [], false) }}" aria-label="All habits">
                <x-icon name="list" />
            </a>
            <button type="button" class="icon" data-open="new-habit" aria-label="New habit" aria-haspopup="dialog">
                <x-icon name="plus" />
            </button>
            <x-logout />
        </div>
    </header>

    <main data-today="{{ $today }}" data-timezone="{{ $timezone }}">
        @if ($daily->isNotEmpty() || $monthly->isNotEmpty())
            @if ($daily->isNotEmpty())
                <ul class="habits">
                    @foreach ($daily as $card)
                        @include('today-card', [...$card, 'heading' => 'h2'])
                    @endforeach
                </ul>
            @else
                <p class="note">Nothing due today.</p>
            @endif
            @if ($monthly->isNotEmpty())
                <section class="monthly" aria-labelledby="this-month">
                    <h2 id="this-month">This month</h2>
                    <ul class="habits">
                        @foreach ($monthly as $card)
                            @include('today-card', [...$card, 'heading' => 'h3'])
                        @endforeach
                    </ul>
                </section>
            @endif
        @else
            <div class="empty">
                @if ($hasHabits)
                    <h2>Nothing due today</h2>
                    <p>Your habits will show up on their days.</p>
                @else
                    <h2>No habits yet</h2>
                    <p>Add one and check it off each day.</p>
                    <button type="button" data-open="new-habit" aria-haspopup="dialog">Add your first habit</button>
                @endif
            </div>
        @endif
    </main>

    @include('type-change-dialog')

    <template id="edit-form">
        <x-habit-edit />
    </template>

    @php
        // La bolsa por defecto es la del alta: los errores de una tarjeta van en la suya.
        $rejected = $errors->hasAny(['name', 'type', 'days', 'days.*']);
        $daysError = $errors->first('days') ?: $errors->first('days.*');
        $type = $rejected && old('type') === 'monthly' ? 'monthly' : 'weekly';
        $days = $rejected ? array_map(intval(...), (array) old('days', [])) : \App\Domain\Frequency::EVERY_DAY;
        // Lo elegido tiene que verse: con «More options» cerrado, se crearía algo que no está a la vista.
        $moreOpen = $daysError || $errors->has('type') || $type === 'monthly' || count($days) < 7;
    @endphp
    <dialog id="new-habit" aria-labelledby="new-habit-title" @if ($rejected) data-autoopen @endif>
        <h2 id="new-habit-title">New habit</h2>
        <form method="post" action="{{ route('habits.store') }}" data-busy="Adding…" novalidate>
            @csrf
            <x-field name="name" label="Name" maxlength="100" autocomplete="off" />
            <details class="more" @if ($moreOpen) open @endif>
                <summary>More options</summary>
                @include('frequency-fields', [
                    'id' => 'new',
                    'type' => $type,
                    'days' => $days,
                    'daysError' => $daysError,
                    // Con el nombre también mal, el foco va al nombre, que está antes.
                    'focusDays' => ! $errors->has('name'),
                ])
            </details>
            <button type="submit">Add habit</button>
        </form>
        <form method="dialog">
            <button class="quiet">Cancel</button>
        </form>
    </dialog>
</x-layout>
