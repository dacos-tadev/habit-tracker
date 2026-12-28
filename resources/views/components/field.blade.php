@props(['name', 'label', 'type' => 'text', 'hint' => null])
{{-- Lo que se envió, solo si es texto: una lista enviada a mano rompería la página. --}}
@php($old = old($name))
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($type !== 'password') value="{{ is_string($old) ? $old : '' }}" @endif
        @if ($errors->has($name)) aria-invalid="true" autofocus @endif
        @if ($errors->has($name) || $hint) aria-describedby="{{ $name }}-note" @endif
        required
        {{ $attributes }}
    >
    @if ($errors->has($name))
        <p class="error" id="{{ $name }}-note">{{ $errors->first($name) }}</p>
    @elseif ($hint)
        <p class="hint" id="{{ $name }}-note">{{ $hint }}</p>
    @endif
</div>
