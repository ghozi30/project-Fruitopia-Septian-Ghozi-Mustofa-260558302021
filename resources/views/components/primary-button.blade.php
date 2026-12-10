<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#1A362D] border border-transparent rounded-full font-medium text-xs text-[#FAF8F5] tracking-wide hover:bg-[#132922] focus:bg-[#132922] active:bg-[#0F211B] focus:outline-none focus:ring-2 focus:ring-[#1A362D] focus:ring-offset-2 disabled:opacity-50 transition ease-out duration-150']) }}>
    {{ $slot }}
</button>
