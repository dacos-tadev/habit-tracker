{{-- `id`, `bag` y `value` solo hacen falta cuando el formulario se repite en la página. --}}
@props(['name', 'label', 'type' => 'text', 'hint' => null, 'id' => null, 'bag' => 'default', 'value' => null])
@php
    $id ??= $name;
    $bagErrors = $errors->getBag($bag);
@endphp
<div class="field">
    <label for="{{ $id }}">{{ $label }}</label>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($type !== 'password') value="{{ $value ?? old($name) }}" @endif
        @if ($bagErrors->has($name)) aria-invalid="true" autofocus @endif
        @if ($bagErrors->has($name) || $hint) aria-describedby="{{ $id }}-note" @endif
        required
        {{ $attributes }}
    >
    @if ($bagErrors->has($name))
        <p class="error" id="{{ $id }}-note">{{ $bagErrors->first($name) }}</p>
    @elseif ($hint)
        <p class="hint" id="{{ $id }}-note">{{ $hint }}</p>
    @endif
</div>
