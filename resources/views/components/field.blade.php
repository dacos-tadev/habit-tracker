@props(['name', 'label', 'type' => 'text', 'hint' => null])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name) }}" @endif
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
