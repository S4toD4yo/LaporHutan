@props(['id', 'label', 'icon', 'type' => 'text'])
<div class="field">
    <label for="{{ $id }}">{{ $label }}</label>
    <div class="input-wrap">
        <x-auth.icon :name="$icon" />
        <input id="{{ $id }}" name="{{ $id }}" type="{{ $type }}" required
               aria-describedby="{{ $id }}-error" {{ $attributes }}>
        @if ($type === 'password')
            <button class="reveal" type="button" aria-controls="{{ $id }}" aria-label="Tampilkan {{ strtolower($label) }}">
                <x-auth.icon name="eye" />
                <x-auth.icon name="eye-off" />
            </button>
        @endif
    </div>
    <p id="{{ $id }}-error" class="error" aria-live="polite"></p>
</div>
