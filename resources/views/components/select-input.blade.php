@props(['disabled' => false])

<select @disabled($disabled) {{ $attributes->merge(['class' => 'siap-field pr-9']) }}>
    {{ $slot }}
</select>
