{{-- El aviso antes de cambiar entre semanal y mensual. Confirmar repite el envío; cancelar no envía nada. --}}
@if ($change = session('type-change'))
    @php($type = $change['frequency'] === 'monthly' ? 'monthly' : 'weekly')
    <dialog id="type-change" aria-labelledby="type-change-title" aria-describedby="type-change-note" data-autoopen>
        <h2 id="type-change-title">Change to {{ $type }}?</h2>
        <p id="type-change-note">
            {{ $change['tomorrow'] ? 'From tomorrow, the' : 'The' }} current and best streak go back to 0. The history is kept.
        </p>
        <form method="post" action="{{ route('habits.update', $change['habit'], false) }}" data-busy="Saving…">
            @csrf
            @method('PUT')
            <input type="hidden" name="habit_name" value="{{ $change['name'] }}">
            <input type="hidden" name="type" value="{{ $type }}">
            @if ($type === 'weekly')
                @foreach (explode(',', $change['frequency']) as $day)
                    <input type="hidden" name="days[]" value="{{ $day }}">
                @endforeach
            @endif
            <input type="hidden" name="loaded" value="{{ $change['loaded'] }}">
            <input type="hidden" name="confirm_type_change" value="1">
            <button type="submit">Change to {{ $type }}</button>
        </form>
        <form method="dialog">
            {{-- El foco empieza en la salida: un Enter de más no reinicia nada. --}}
            <button class="quiet" autofocus>Cancel</button>
        </form>
    </dialog>
@endif
