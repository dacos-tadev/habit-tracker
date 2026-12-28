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
        @if ($cards->isNotEmpty())
            <ul class="habits">
                @foreach ($cards as ['habit' => $habit, 'done' => $done, 'streaks' => $streaks, 'frequency' => $frequency])
                    {{-- Un guardado rechazado vuelve con la tarjeta abierta, para leer el motivo. --}}
                    @php($open = $errors->getBag("habit{$habit->id}")->any())
                    <li class="habit">
                        <div class="about">
                            <h2>
                                <button type="button" class="expand" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="edit-{{ $habit->id }}">
                                    <span>{{ $habit->name }}</span>
                                    <x-icon name="chevron-down" />
                                </button>
                            </h2>
                            <p class="streak" aria-live="polite" aria-atomic="true">
                                Streak <span data-current>{{ $streaks->current }}</span>
                                · Best <span data-best>{{ $streaks->best }}</span>
                            </p>
                        </div>
                        <button
                            type="button"
                            class="check"
                            aria-label="Done: {{ $habit->name }}"
                            aria-pressed="{{ $done ? 'true' : 'false' }}"
                            data-url="{{ route('completions.store', [$habit, $today], false) }}"
                        >
                            <x-icon name="check" />
                        </button>
                        <p class="card-alert" role="alert" data-alert></p>
                        {{-- El formulario se pone aquí al abrir la tarjeta; el de un guardado rechazado ya viene. --}}
                        <div
                            class="quick-edit"
                            id="edit-{{ $habit->id }}"
                            data-action="{{ route('habits.update', $habit, false) }}"
                            data-name="{{ $habit->name }}"
                            data-frequency="{{ $frequency->code() }}"
                            @if (! $open) hidden @endif
                        >
                            @if ($open)
                                <x-habit-edit :habit="$habit" :frequency="$frequency" />
                            @endif
                            <a href="{{ route('habits.show', $habit, false) }}">History</a>
                        </div>
                    </li>
                @endforeach
            </ul>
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

    <template id="edit-form">
        <x-habit-edit />
    </template>

    <dialog id="new-habit" aria-labelledby="new-habit-title" @if ($errors->has('name')) data-autoopen @endif>
        <h2 id="new-habit-title">New habit</h2>
        <form method="post" action="{{ route('habits.store') }}" data-busy="Adding…">
            @csrf
            <x-field name="name" label="Name" maxlength="100" autocomplete="off" />
            <button type="submit">Add habit</button>
        </form>
        <form method="dialog">
            <button class="quiet">Cancel</button>
        </form>
    </dialog>
</x-layout>
