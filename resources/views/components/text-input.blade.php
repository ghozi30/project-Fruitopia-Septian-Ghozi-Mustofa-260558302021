@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#E6DFD3] bg-[#FAF6F0] text-[#1A362D] placeholder-[#5C6660] focus:border-[#1A362D] focus:ring-[#1A362D] rounded-md transition duration-150']) }}>
