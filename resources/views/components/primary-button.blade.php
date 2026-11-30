<button {{ $attributes->merge(['type' => 'submit', 'class' => 'ac-btn ac-btn-primary']) }}>
    {{ $slot }}
</button>
