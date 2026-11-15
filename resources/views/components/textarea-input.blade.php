@props(['disabled' => false])

<textarea @disabled($disabled) {{ $attributes->merge(['class' => 'siap-field min-h-[112px] resize-y']) }}>{{ $slot }}</textarea>
