<div
    x-data
    x-init="
        window.dispatchEvent(new CustomEvent('navbar-cart-count', { detail: { count: Number($wire.cartCount || 0) } }));
        $wire.$watch('cartCount', (val) => window.dispatchEvent(new CustomEvent('navbar-cart-count', { detail: { count: Number(val || 0) } })));
    "
>
    @auth
        @if (auth()->user()->isBuyer())
            <a
                href="{{ route('cart.index') }}"
                wire:navigate.hover
                x-on:click="userMenuOpen = false"
                class="flex items-center justify-between gap-2.5 px-4 py-2 text-sm transition {{ request()->routeIs('cart.*') ? 'bg-[#E6EFE9]/70 font-semibold text-[#1A362D]' : 'text-[#1A362D] hover:bg-[#FAF7F2]' }}"
            >
                <span class="inline-flex items-center gap-2.5">
                    <svg class="h-4 w-4 shrink-0 text-[#5C6660]" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span>Keranjang Belanja</span>
                </span>
                @if ($cartCount > 0)
                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#C0451B] px-1.5 text-[11px] font-semibold text-white tabular-nums">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        @endif
    @endauth
</div>
