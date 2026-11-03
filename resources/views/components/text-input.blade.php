@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'sikat-field']) }}>
