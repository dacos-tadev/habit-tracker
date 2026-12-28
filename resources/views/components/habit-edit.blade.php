{{-- El nombre y los días de un hábito. Sale en la pantalla del hábito y, en Today, una sola vez:
     vacío, en la plantilla que se rellena con los datos de la tarjeta que se abre. --}}
@props(['habit' => null, 'frequency' => new \App\Domain\Frequency(\App\Domain\Frequency::EVERY_DAY)])
@php
    $bag = $habit ? $errors->getBag("habit{$habit->id}") : new \Illuminate\Support\MessageBag;
    // Tras un guardado rechazado se enseña lo que se envió; si no, lo guardado.
    $failed = $bag->any();
    // Quien envía a mano una lista en lugar de un texto vuelve a ver lo guardado.
    $sent = old('habit_name');
    $name = $failed && ! is_array($sent) ? (string) $sent : $habit?->name;
    $days = $failed ? array_map(intval(...), (array) old('days', [])) : $frequency->days();
    // Con qué se cargó el formulario: guardar sin tocarlo no deshace un cambio hecho desde otro sitio.
    $loaded = $failed && is_string(old('loaded')) ? old('loaded') : $frequency->code();
    $daysError = $bag->first('days') ?: $bag->first('days.*');
    $id = 'habit-'.($habit->id ?? 'new');
@endphp
<form method="post" @if ($habit) action="{{ route('habits.update', $habit, false) }}" @endif data-busy="Saving…">
    @csrf
    @method('PUT')
    <input type="hidden" name="loaded" value="{{ $loaded }}">
    {{-- Escrito a mano y no con x-field: los nombres y los errores son los de cada hábito. --}}
    <div class="field">
        <label for="{{ $id }}-name">Name</label>
        <input
            id="{{ $id }}-name"
            type="text"
            name="habit_name"
            value="{{ $name }}"
            maxlength="100"
            autocomplete="off"
            required
            @if ($bag->has('habit_name')) aria-invalid="true" aria-describedby="{{ $id }}-name-note" autofocus @endif
        >
        @if ($bag->has('habit_name'))
            <p class="error" id="{{ $id }}-name-note">{{ $bag->first('habit_name') }}</p>
        @endif
    </div>
    <fieldset class="days" @if ($daysError) aria-describedby="{{ $id }}-days-error" @endif>
        <legend>Days</legend>
        @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $index => $weekday)
            <label>
                <input type="checkbox" name="days[]" value="{{ $index + 1 }}" @checked(in_array($index + 1, $days, true)) @if ($daysError && $index === 0 && ! $bag->has('habit_name')) autofocus @endif>
                <span aria-hidden="true">{{ substr($weekday, 0, 2) }}</span>
                <span class="visually-hidden">{{ $weekday }}</span>
            </label>
        @endforeach
    </fieldset>
    @if ($daysError)
        <p class="error" id="{{ $id }}-days-error">{{ $daysError }}</p>
    @endif
    <button type="submit">Save</button>
</form>
