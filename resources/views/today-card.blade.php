{{-- Una tarjeta de Today. Es un include y no un componente: se repite por cada hábito. --}}
{{-- Un guardado rechazado vuelve con la tarjeta abierta, para leer el motivo. --}}
@php($open = $errors->getBag("habit{$habit->id}")->any())
<li class="habit">
    <div class="about">
        <{{ $heading }}>
            <button type="button" class="expand" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="edit-{{ $habit->id }}">
                <span>{{ $habit->name }}</span>
                <x-icon name="chevron-down" />
            </button>
        </{{ $heading }}>
        <p class="streak" aria-live="polite" aria-atomic="true">
            Streak <span data-current>{{ $streaks->current }}</span>
            · Best <span data-best>{{ $streaks->best }}</span>
        </p>
        @if ($locked)
            <p class="streak" id="done-{{ $habit->id }}">Done on {{ gmdate('j F', strtotime("$date UTC")) }}</p>
        @endif
    </div>
    <button
        type="button"
        class="check"
        aria-label="Done: {{ $habit->name }}"
        aria-pressed="{{ $done ? 'true' : 'false' }}"
        data-url="{{ route('completions.store', [$habit, $date], false) }}"
        @if ($locked) aria-describedby="done-{{ $habit->id }}" disabled @endif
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
