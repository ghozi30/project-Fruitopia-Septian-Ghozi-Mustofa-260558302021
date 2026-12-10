@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-xs sm:text-sm text-[#1A362D]']) }}>
    {{ $value ?? $slot }}
</label>
