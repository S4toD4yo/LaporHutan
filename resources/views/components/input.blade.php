{{--
    Input teks dengan label, ikon Phosphor, dan pesan error dari validasi server.
    type="password" otomatis punya tombol lihat/sembunyikan.
    Contoh: <x-input name="email" type="email" label="Email" icon="envelope" placeholder="Isi email" />
--}}
@props(['name', 'label', 'icon', 'type' => 'text'])

@php
    $isPassword = $type === 'password';
    $hasError = $errors->has($name);
@endphp

<div class="form-field" @if ($isPassword) x-data="{ visible: false }" @endif>
    <label for="{{ $name }}" class="sp form-label">{{ $label }}</label>

    <div @class(['input-field', 'has-error' => $hasError])>
        <i class="ph ph-{{ $icon }}" aria-hidden="true"></i>
        <input id="{{ $name }}" name="{{ $name }}"
               @if ($isPassword) type="password" :type="visible ? 'text' : 'password'" @else type="{{ $type }}" value="{{ old($name) }}" @endif
               @if ($hasError) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
               {{ $attributes }}>

        @if ($isPassword)
            <button type="button" class="input-toggle" @click="visible = !visible"
                    :aria-label="visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" aria-label="Tampilkan kata sandi">
                <i class="ph" :class="visible ? 'ph-eye' : 'ph-eye-slash'" aria-hidden="true"></i>
            </button>
        @endif
    </div>

    @error($name)
        <p class="sp field-error" id="{{ $name }}-error">{{ $message }}</p>
    @enderror
</div>
