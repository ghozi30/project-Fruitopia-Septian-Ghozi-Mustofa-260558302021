<x-storefront-layout>
    @if (isset($header))
        <x-slot name="header">
            {{ $header }}
        </x-slot>
    @endif

    {{ $slot }}
</x-storefront-layout>
