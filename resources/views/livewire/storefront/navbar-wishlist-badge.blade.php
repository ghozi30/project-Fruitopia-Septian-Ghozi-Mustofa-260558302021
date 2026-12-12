<div
    x-data
    x-init="
        window.dispatchEvent(new CustomEvent('navbar-wishlist-count', { detail: { count: Number($wire.wishlistCount || 0) } }));
        $wire.$watch('wishlistCount', (val) => window.dispatchEvent(new CustomEvent('navbar-wishlist-count', { detail: { count: Number(val || 0) } })));
    "
>
    @auth
        @if (auth()->user()->isBuyer())
            <a
                href="{{ route('wishlist.index') }}"
                wire:navigate.hover
                x-on:click="userMenuOpen = false"
                class="flex items-center justify-between gap-2.5 px-4 py-2 text-sm transition {{ request()->routeIs('wishlist.*') ? 'bg-[#E6EFE9]/70 font-semibold text-[#1A362D]' : 'text-[#1A362D] hover:bg-[#FAF7F2]' }}"
            >
                <span class="inline-flex items-center gap-2.5">
                    <svg class="h-4 w-4 shrink-0 {{ $wishlistCount > 0 ? 'fill-[#C0451B] text-[#C0451B]' : 'text-[#5C6660]' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                    </svg>
                    <span>Wishlist Favorit</span>
                </span>
                @if ($wishlistCount > 0)
                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#C0451B] px-1.5 text-[11px] font-semibold text-white tabular-nums">
                        {{ $wishlistCount }}
                    </span>
                @endif
            </a>
        @endif
    @endauth
</div>
