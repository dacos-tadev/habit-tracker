{{-- El nombre y la frecuencia de un hábito. Sale en la pantalla del hábito y en Today: vacío, en la
     plantilla que se rellena al abrir una tarjeta, y relleno en la de un guardado rechazado. --}}
@props(['habit' => null, 'frequency' => new \App\Domain\Frequency(\App\Domain\Frequency::EVERY_DAY)])
@php
    $bag = $habit ? $errors->getBag("habit{$habit->id}") : new \Illuminate\Support\MessageBag;
    // Tras un guardado rechazado se enseña lo que se envió; si no, lo guardado.
    $failed = $bag->any();
    // Quien envía a mano una lista en lugar de un texto vuelve a ver lo guardado.
    $sent = old('habit_name');
    $name = $failed && ! is_array($sent) ? (string) $sent : $habit?->name;
    $type = ($failed ? old('type') === 'monthly' : $frequency->isMonthly()) ? 'monthly' : 'weekly';
    // Los de un hábito mensual salen todos marcados, para pasarlo a semanal sin elegirlos uno a uno.
    $days = $failed
        ? array_map(intval(...), (array) old('days', []))
        : ($frequency->isMonthly() ? \App\Domain\Frequency::EVERY_DAY : $frequency->days());
    // Con qué se cargó el formulario: guardar sin tocarlo no deshace un cambio hecho desde otro sitio.
    $loaded = $failed && is_string(old('loaded')) ? old('loaded') : $frequency->code();
    $daysError = $bag->first('days') ?: $bag->first('days.*');
    $id = 'habit-'.($habit->id ?? 'new');
@endphp
<form method="post" @if ($habit) action="{{ route('habits.update', $habit, false) }}" @endif data-busy="Saving…" novalidate>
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
    @include('frequency-fields', ['focusDays' => ! $bag->has('habit_name')])
    <button type="submit">Save</button>
</form>
