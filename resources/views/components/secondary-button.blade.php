<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-[#E6DFD3] rounded-full font-medium text-xs text-[#1A362D] tracking-wide hover:border-[#1A362D] focus:outline-none focus:ring-2 focus:ring-[#1A362D] focus:ring-offset-2 disabled:opacity-50 transition ease-out duration-150']) }}>
    {{ $slot }}
</button>
