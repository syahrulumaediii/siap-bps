<button {{ $attributes->merge(['type' => 'submit', 'class' => 'siap-btn-primary']) }}>
    {{ $slot }}
</button>
