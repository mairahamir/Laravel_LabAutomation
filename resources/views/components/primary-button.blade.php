<button {{ $attributes->merge(['type' => 'submit', 
'class' => 'btn btn-dark btn-sm fw-semibold text-uppercase']) }}>
    {{ $slot }}
</button>

