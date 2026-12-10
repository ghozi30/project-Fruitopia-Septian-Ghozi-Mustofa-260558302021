@props([
    'disabled' => false,
    'wrapperClass' => 'mt-1',
    'buttonPadding' => 'pr-3',
])

<div x-data="{ show: false }" class="relative {{ $wrapperClass }}">
    @isset($leading)
        {{ $leading }}
    @endisset

    <x-text-input
        :disabled="$disabled"
        type="password"
        x-bind:type="show ? 'text' : 'password'"
        {{ $attributes->merge(['class' => 'block w-full pr-10']) }}
    />

    <button
        type="button"
        x-on:click="show = !show"
        class="absolute inset-y-0 right-0 flex items-center {{ $buttonPadding }} text-[#5C6660] hover:text-[#1A362D] focus:outline-none focus:text-[#1A362D] transition"
        x-bind:aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
    >
        <svg x-show="!show" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12.32a1 1 0 010-.64C3.42 7.51 7.36 4.5 12 4.5c4.64 0 8.57 3.01 9.96 7.18a1 1 0 010 .64C20.58 16.49 16.64 19.5 12 19.5c-4.64 0-8.57-3.01-9.96-7.18z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <svg x-show="show" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.22A10.48 10.48 0 001.93 12C3.23 16.34 7.24 19.5 12 19.5c.99 0 1.95-.14 2.86-.4M6.23 6.23A10.45 10.45 0 0112 4.5c4.76 0 8.77 3.16 10.07 7.5a10.52 10.52 0 01-4.29 5.77M6.23 6.23L3 3m3.23 3.23l3.65 3.65m7.89 7.89L21 21m-3.23-3.23l-3.65-3.65m0 0a3 3 0 10-4.24-4.24m4.24 4.24L9.88 9.88" />
        </svg>
    </button>
</div>
