<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-outline-secondary btn-sm fw-semibold text-uppercase shadow-sm']) }}>
    {{ $slot }}
</button>
