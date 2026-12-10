@php
    $alt = $attributes->get('alt', config('app.name', 'Fruitopia'));
@endphp

<img
    src="{{ asset('images/fruitopia-logo.png') }}"
    alt="{{ $alt }}"
    width="256"
    height="256"
    decoding="async"
    {{ $attributes->except('alt')->merge(['class' => 'object-contain']) }}
>
