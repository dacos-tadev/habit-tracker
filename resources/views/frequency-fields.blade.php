{{-- El tipo y los días de un hábito, para crearlo y para editarlo. Con «Monthly», el CSS esconde los días. --}}
<fieldset class="type">
    <legend>Repeats</legend>
    @foreach (['weekly' => 'Weekly', 'monthly' => 'Monthly'] as $value => $label)
        <label><input type="radio" name="type" value="{{ $value }}" @checked($type === $value)> {{ $label }}</label>
    @endforeach
</fieldset>
<fieldset class="days" @if ($daysError) aria-describedby="{{ $id }}-days-error" @endif>
    <legend>Days</legend>
    @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $index => $weekday)
        <label>
            <input type="checkbox" name="days[]" value="{{ $index + 1 }}" @checked(in_array($index + 1, $days, true)) @if ($daysError && $index === 0 && ($focusDays ?? true)) autofocus @endif>
            <span aria-hidden="true">{{ substr($weekday, 0, 2) }}</span>
            <span class="visually-hidden">{{ $weekday }}</span>
        </label>
    @endforeach
</fieldset>
@if ($daysError)
    <p class="error" id="{{ $id }}-days-error">{{ $daysError }}</p>
@endif
