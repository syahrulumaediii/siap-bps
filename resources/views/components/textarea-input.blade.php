@props(['disabled' => false])

<textarea @disabled($disabled) {{ $attributes->merge(['class' => 'sikat-field min-h-[112px] resize-y']) }}>{{ $slot }}</textarea>
