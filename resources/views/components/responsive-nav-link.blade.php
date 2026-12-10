@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-4 pe-4 py-2.5 border-l-2 border-[#1A362D] text-start text-sm font-semibold text-[#1A362D] bg-white focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full ps-4 pe-4 py-2.5 border-l-2 border-transparent text-start text-sm font-medium text-[#5C6660] hover:text-[#1A362D] hover:bg-white/70 hover:border-[#C0451B] focus:outline-none focus:text-[#1A362D] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
