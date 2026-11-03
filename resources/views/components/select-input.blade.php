@props(['disabled' => false])

<select @disabled($disabled) {{ $attributes->merge(['class' => 'sikat-field pr-9']) }}>
    {{ $slot }}
</select>
