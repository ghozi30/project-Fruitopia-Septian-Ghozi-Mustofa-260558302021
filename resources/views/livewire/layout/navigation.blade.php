<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: false);
    }
}; ?>

<div>
<header
    x-data="{
        userMenuOpen: false,
        searchQuery: @js((string) request()->query('q', '')),
        isHome: {{ request()->routeIs('home') ? 'true' : 'false' }},
        homeUrl: @js(route('home')),
        scrollToCatalog() {
            const el = document.getElementById('hasil-etalase-buah') || document.getElementById('etalase-katalog');
            if (! el) return;
            const rect = el.getBoundingClientRect();
            const offset = window.innerWidth < 640 ? 128 : 84;
            if (rect.top < offset - 20 || rect.top > offset + 120) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        },
        emitSearch() {
            if (this.isHome) {
                $dispatch('catalog-search-updated', { search: this.searchQuery });
                if (this.searchQuery.trim() !== '') {
                    this.scrollToCatalog();
                }
            }
        },
        submitSearch() {
            const q = this.searchQuery.trim();
            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
            if (this.isHome) {
                $dispatch('catalog-search-updated', { search: q });
                (document.getElementById('hasil-etalase-buah') || document.getElementById('etalase-katalog'))?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                return;
            }
            const target = q !== ''
                ? `${this.homeUrl}?q=${encodeURIComponent(q)}#hasil-etalase-buah`
                : `${this.homeUrl}#hasil-etalase-buah`;
            if (window.Livewire && typeof window.Livewire.navigate === 'function') {
                window.Livewire.navigate(target);
            } else {
                window.location.href = target;
            }
        },
        clearSearch() {
            this.searchQuery = '';
            if (this.isHome) {
                $dispatch('catalog-search-updated', { search: '' });
            }
        }
    }"
    x-on:keydown.escape.window="userMenuOpen = false"
    x-on:navbar-search-synced.window="searchQuery = ($event.detail && typeof $event.detail.search === 'string') ? $event.detail.search : ''"
    class="fixed top-0 inset-x-0 z-40 bg-[#FAF7F2]/95 backdrop-blur-md border-b border-[#E6DFD5]"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Row (Tokopedia-style: Logo | Search | Compact Icons | Divider | Account) -->
        <div class="flex h-16 sm:h-[70px] items-center justify-between gap-3 sm:gap-5">
            <!-- Left: Brand Logo -->
            <div class="flex items-center shrink-0">
                <a href="{{ route('home') }}" wire:navigate.hover class="flex items-center gap-2.5 group shrink-0">
                    <x-application-logo alt="Logo Fruitopia" class="h-8 w-8 shrink-0 transition-transform duration-200 group-hover:scale-105" />
                    <span class="font-display text-2xl sm:text-[1.7rem] font-normal tracking-tight text-[#1A362D]">
                        Fruitopia
                    </span>
                </a>
            </div>

            <!-- Center: Clean Tokopedia-style Search Bar (sm+ in main row) -->
            <form
                x-on:submit.prevent="submitSearch()"
                class="hidden sm:flex flex-1 max-w-2xl"
                role="search"
                aria-label="Cari buah di Fruitopia"
            >
                <div class="relative w-full">
                    <label for="navbar-search" class="sr-only">Cari nama buah</label>
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#5C6660]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <input
                        id="navbar-search"
                        type="search"
                        x-model="searchQuery"
                        x-on:input.debounce.300ms="emitSearch()"
                        placeholder="Cari buah segar di Fruitopia..."
                        class="block w-full rounded-lg border border-[#E6DFD5] bg-white py-2 pl-10 pr-9 text-sm text-[#1A362D] placeholder-[#5C6660] focus:border-[#1A362D] focus:ring-1 focus:ring-[#1A362D] transition"
                    >
                    <button
                        type="button"
                        x-cloak
                        x-show="searchQuery.length > 0"
                        x-on:click="clearSearch()"
                        class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-[#5C6660] hover:text-[#1A362D]"
                        aria-label="Hapus pencarian"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Right: Unified Profile Dropdown (when logged in) or Auth Buttons (when guest) across ALL devices -->
            <div class="flex items-center shrink-0 {{ auth()->check() ? '' : 'gap-2 sm:gap-2.5' }}">
                @auth
                    @php
                        $shortName = \Illuminate\Support\Str::of(auth()->user()->name)->trim()->before(' ')->value() ?: auth()->user()->name;
                        $initial = mb_strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)) ?: 'U';
                        $initialCartCount = auth()->user()->isBuyer()
                            ? \App\Support\BuyerSectionBadgeTracker::unreadCartCount((int) auth()->id())
                            : 0;
                        $initialOrdersCount = auth()->user()->isBuyer()
                            ? \App\Support\OrderStatusBadgeTracker::totalUnread((int) auth()->id())
                            : 0;
                        $initialWishlistCount = auth()->user()->isBuyer()
                            ? \App\Support\BuyerSectionBadgeTracker::unreadWishlistCount((int) auth()->id())
                            : 0;
                    @endphp

                    <div
                        class="relative"
                        x-data="{
                            cartCount: {{ $initialCartCount }},
                            ordersCount: {{ $initialOrdersCount }},
                            wishlistCount: {{ $initialWishlistCount }},
                            get totalNotice() {
                                return Number(this.cartCount || 0) + Number(this.ordersCount || 0) + Number(this.wishlistCount || 0);
                            }
                        }"
                        x-on:click.outside="userMenuOpen = false"
                        x-on:navbar-cart-count.window="cartCount = Number($event.detail?.count ?? 0)"
                        x-on:navbar-orders-count.window="ordersCount = Number($event.detail?.count ?? 0)"
                        x-on:navbar-wishlist-count.window="wishlistCount = Number($event.detail?.count ?? 0)"
                    >
                        <button
                            type="button"
                            x-on:click="userMenuOpen = ! userMenuOpen"
                            :aria-expanded="userMenuOpen ? 'true' : 'false'"
                            aria-label="Menu akun {{ $shortName }}"
                            class="inline-flex shrink-0 whitespace-nowrap items-center gap-1.5 sm:gap-2 rounded-lg px-2 py-1.5 text-sm font-medium text-[#1A362D] hover:bg-[#E6EFE9] transition"
                        >
                            <span class="relative flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#1A362D] text-xs font-semibold text-[#FAF7F2]">
                                {{ $initial }}
                                <span
                                    x-cloak
                                    x-show="totalNotice > 0"
                                    x-text="totalNotice > 99 ? '99+' : totalNotice"
                                    class="absolute -top-1 -right-1 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-[#C0451B] px-1 text-[10px] font-bold leading-none text-white ring-2 ring-[#FAF7F2] tabular-nums"
                                    aria-hidden="true"
                                ></span>
                            </span>
                            <span
                                class="hidden sm:inline max-w-[120px] truncate"
                                x-data="{ shortName: @js($shortName) }"
                                x-text="shortName"
                                x-on:profile-updated.window="shortName = ($event.detail.name || '').trim().split(/\s+/)[0] || $event.detail.name"
                            >{{ $shortName }}</span>
                            <svg class="h-3.5 w-3.5 text-[#5C6660] transition-transform duration-150" :class="userMenuOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Unified Account Dropdown Menu (Desktop, Tablet & Mobile) -->
                        <div
                            x-cloak
                            x-show="userMenuOpen"
                            x-transition:enter="transition ease-out duration-120"
                            x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                            class="absolute right-0 mt-2 w-64 max-w-[calc(100vw-2rem)] rounded-xl border border-[#E6DFD5] bg-white py-2 shadow-lg z-50"
                        >
                            <div class="px-4 py-2.5 border-b border-[#E6DFD5]">
                                <p
                                    class="truncate text-sm font-semibold text-[#1A362D]"
                                    x-data="{ name: @js(auth()->user()->name) }"
                                    x-text="name"
                                    x-on:profile-updated.window="name = $event.detail.name"
                                >{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-[#5C6660]">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="py-1">
                                @if (auth()->user()->isBuyer())
                                    <livewire:storefront.navbar-wishlist-badge variant="dropdown" :initial-count="$initialWishlistCount" wire:key="nav-wishlist-dropdown" />
                                    <livewire:storefront.navbar-cart-badge variant="dropdown" :initial-count="$initialCartCount" wire:key="nav-cart-dropdown" />
                                    <livewire:storefront.navbar-orders-badge variant="dropdown" :initial-count="$initialOrdersCount" wire:key="nav-orders-dropdown" />

                                    <div class="my-1 border-t border-[#E6DFD5]"></div>
                                @endif

                                <a
                                    href="{{ route('profile') }}"
                                    wire:navigate.hover
                                    x-on:click="userMenuOpen = false"
                                    class="flex items-center gap-2.5 px-4 py-2 text-sm transition {{ request()->routeIs('profile') ? 'bg-[#E6EFE9]/70 font-semibold text-[#1A362D]' : 'text-[#1A362D] hover:bg-[#FAF7F2]' }}"
                                >
                                    <svg class="h-4 w-4 shrink-0 text-[#5C6660]" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                    <span>Profil • {{ $shortName }}</span>
                                </a>

                                @if (auth()->user()->isAdmin())
                                    <a
                                        href="{{ route('admin.dashboard') }}"
                                        wire:navigate.hover
                                        x-on:click="userMenuOpen = false"
                                        class="flex items-center gap-2.5 px-4 py-2 text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#E6EFE9]/70 font-semibold text-[#1A362D]' : 'text-[#1A362D] hover:bg-[#FAF7F2]' }}"
                                    >
                                        <svg class="h-4 w-4 shrink-0 text-[#5C6660]" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                        </svg>
                                        <span>Dashboard Admin</span>
                                    </a>

                                    <livewire:storefront.navbar-orders-badge variant="dropdown" :initial-count="$initialOrdersCount" wire:key="nav-orders-dropdown" />
                                @endif
                            </div>

                            <div class="border-t border-[#E6DFD5] pt-1">
                                <button
                                    type="button"
                                    wire:click="logout"
                                    class="flex w-full items-center gap-2.5 px-4 py-2 text-left text-sm font-medium text-[#C0451B] hover:bg-[#C0451B]/5 transition"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="shrink-0 whitespace-nowrap rounded-lg border border-[#1A362D] bg-white px-3 py-1.5 text-xs sm:px-4 sm:text-sm font-semibold text-[#1A362D] hover:bg-[#E6EFE9] transition"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="shrink-0 whitespace-nowrap rounded-lg bg-[#C0451B] px-3 py-1.5 text-xs sm:px-4 sm:text-sm font-semibold text-white hover:bg-[#A63914] transition"
                    >
                        Daftar
                    </a>
                @endauth
            </div>
        </div>

        <!-- Mobile-Only Search Row (< 640px) -->
        <form
            x-on:submit.prevent="submitSearch()"
            class="pb-3 sm:hidden"
            role="search"
            aria-label="Cari buah di Fruitopia (Mobile)"
        >
            <div class="relative w-full">
                <label for="navbar-search-mobile" class="sr-only">Cari nama buah</label>
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#5C6660]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input
                    id="navbar-search-mobile"
                    type="search"
                    x-model="searchQuery"
                    x-on:input.debounce.300ms="emitSearch()"
                    placeholder="Cari buah segar di Fruitopia..."
                    class="block w-full rounded-lg border border-[#E6DFD5] bg-white py-2 pl-10 pr-9 text-sm text-[#1A362D] placeholder-[#5C6660] focus:border-[#1A362D] focus:ring-1 focus:ring-[#1A362D] transition"
                >
                <button
                    type="button"
                    x-cloak
                    x-show="searchQuery.length > 0"
                    x-on:click="clearSearch()"
                    class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-[#5C6660] hover:text-[#1A362D]"
                    aria-label="Hapus pencarian"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</header>
<div class="h-[116px] sm:h-[71px] shrink-0" aria-hidden="true"></div>
</div>
