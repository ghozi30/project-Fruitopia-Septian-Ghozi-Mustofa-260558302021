<div
    wire:poll.30s.visible="refreshCount"
    x-data
    x-init="
        window.dispatchEvent(new CustomEvent('navbar-orders-count', { detail: { count: Number($wire.unreadCount || 0) } }));
        $wire.$watch('unreadCount', (val) => window.dispatchEvent(new CustomEvent('navbar-orders-count', { detail: { count: Number(val || 0) } })));
    "
>
    @auth
        @if (auth()->user()->isBuyer())
            <a
                href="{{ route('orders.index') }}"
                wire:navigate.hover
                x-on:click="userMenuOpen = false"
                class="flex items-center justify-between gap-2.5 px-4 py-2 text-sm transition {{ request()->routeIs('orders.*') ? 'bg-[#E6EFE9]/70 font-semibold text-[#1A362D]' : 'text-[#1A362D] hover:bg-[#FAF7F2]' }}"
            >
                <span class="inline-flex items-center gap-2.5">
                    <svg class="h-4 w-4 shrink-0 text-[#5C6660]" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span>Riwayat Pesanan</span>
                </span>
                @if ($unreadCount > 0)
                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#C0451B] px-1.5 text-[11px] font-semibold text-white tabular-nums">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>
        @else
            <a
                href="{{ route('admin.orders') }}"
                wire:navigate.hover
                x-on:click="userMenuOpen = false"
                class="flex items-center justify-between gap-2.5 px-4 py-2 text-sm transition {{ request()->routeIs('admin.orders*') ? 'bg-[#E6EFE9]/70 font-semibold text-[#1A362D]' : 'text-[#1A362D] hover:bg-[#FAF7F2]' }}"
            >
                <span class="inline-flex items-center gap-2.5">
                    <svg class="h-4 w-4 shrink-0 text-[#5C6660]" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span>Kelola Pesanan</span>
                </span>
            </a>
        @endif
    @endauth
</div>
