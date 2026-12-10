<?php

use App\Livewire\Actions\Logout;
use App\Models\Order;
use App\Models\Product;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current administrator out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: false);
    }

    /**
     * Get real-time badge counts for operational navigation links.
     *
     * @return array{pendingOrdersCount: int, lowStockCount: int}
     */
    public function with(): array
    {
        return [
            'pendingOrdersCount' => Order::query()->where('status', 'menunggu')->count(),
            'lowStockCount' => Product::query()->active()->lowStock()->count(),
        ];
    }
}; ?>

<div
    x-data
    x-init="
        $nextTick(() => {
            window.dispatchEvent(new CustomEvent('admin-pending-orders-sync', {
                detail: {
                    count: {{ (int) $pendingOrdersCount }},
                    actionUrl: '{{ route('admin.orders', ['status' => 'menunggu']) }}'
                }
            }));
        });
    "
    class="flex h-full flex-col bg-[#16382B] text-[#FAF7F2] select-none"
>
    <!-- Brand Header -->
    <div class="flex h-16 shrink-0 items-center justify-between px-5 border-b border-white/10">
        <a
            href="{{ route('admin.dashboard') }}"
            wire:navigate.hover
            class="flex items-center gap-2.5 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/40 rounded-lg"
        >
            <x-application-logo alt="Logo Fruitopia" class="h-8 w-8 shrink-0" />
            <div class="leading-tight">
                <div class="flex items-center gap-1.5">
                    <span class="font-display text-2xl font-normal tracking-tight text-[#FAF7F2]">
                        Fruitopia
                    </span>
                    <span class="rounded bg-[#C0451B] px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wider text-white">
                        Admin
                    </span>
                </div>
            </div>
        </a>

        <button
            type="button"
            x-on:click="sidebarOpen = false"
            class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-md text-[#FAF7F2]/80 hover:bg-white/10 hover:text-white transition"
            aria-label="Tutup menu"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 overflow-y-auto scrollbar-sidebar overscroll-contain px-3.5 py-5 space-y-6" aria-label="Navigasi Admin">
        @php
            $isDashboard = request()->routeIs('admin.dashboard');
            $isProducts = request()->routeIs('admin.products*');
            $isOrders = request()->routeIs('admin.orders*');
            $isUsers = request()->routeIs('admin.users*');
        @endphp

        <!-- Ringkasan -->
        <div class="space-y-1">
            <p class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-[#FAF7F2]/50">
                Ringkasan
            </p>

            <a
                href="{{ route('admin.dashboard') }}"
                wire:navigate.hover
                class="group relative flex min-h-[40px] items-center justify-between rounded-lg px-3 py-2 text-sm transition-colors {{ $isDashboard ? 'bg-white/12 text-white font-semibold' : 'text-[#FAF7F2]/75 font-medium hover:bg-white/8 hover:text-white' }}"
            >
                <div class="flex items-center gap-3">
                    <svg class="h-[18px] w-[18px] shrink-0 {{ $isDashboard ? 'text-[#C0451B]' : 'text-[#FAF7F2]/60 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    <span>Dashboard</span>
                </div>
                @if ($isDashboard)
                    <span class="h-1.5 w-1.5 rounded-full bg-[#C0451B]" aria-hidden="true"></span>
                @endif
            </a>
        </div>

        <!-- Operasional Toko -->
        <div class="space-y-1">
            <p class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-[#FAF7F2]/50">
                Operasional
            </p>

            <a
                href="{{ route('admin.products') }}"
                wire:navigate.hover
                class="group relative flex min-h-[40px] items-center justify-between rounded-lg px-3 py-2 text-sm transition-colors {{ $isProducts ? 'bg-white/12 text-white font-semibold' : 'text-[#FAF7F2]/75 font-medium hover:bg-white/8 hover:text-white' }}"
            >
                <div class="flex items-center gap-3">
                    <svg class="h-[18px] w-[18px] shrink-0 {{ $isProducts ? 'text-[#C0451B]' : 'text-[#FAF7F2]/60 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    <span>Kelola Produk &amp; Stok</span>
                </div>

                @if ($lowStockCount > 0)
                    <span
                        class="tabular-nums rounded-full bg-[#C0451B] px-2 py-0.5 text-[10px] font-semibold text-white"
                        title="{{ $lowStockCount }} produk berstok menipis"
                    >
                        {{ $lowStockCount }}
                    </span>
                @endif
            </a>

            <a
                href="{{ route('admin.orders') }}"
                wire:navigate.hover
                class="group relative flex min-h-[40px] items-center justify-between rounded-lg px-3 py-2 text-sm transition-colors {{ $isOrders ? 'bg-white/12 text-white font-semibold' : 'text-[#FAF7F2]/75 font-medium hover:bg-white/8 hover:text-white' }}"
            >
                <div class="flex items-center gap-3">
                    <svg class="h-[18px] w-[18px] shrink-0 {{ $isOrders ? 'text-[#C0451B]' : 'text-[#FAF7F2]/60 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                    </svg>
                    <span>Kelola Pesanan</span>
                </div>

                @if ($pendingOrdersCount > 0)
                    <span
                        class="tabular-nums rounded-full bg-[#C0451B] px-2 py-0.5 text-[10px] font-semibold text-white"
                        title="{{ $pendingOrdersCount }} pesanan menunggu proses"
                    >
                        {{ $pendingOrdersCount }} baru
                    </span>
                @endif
            </a>

            <a
                href="{{ route('admin.users') }}"
                wire:navigate.hover
                class="group relative flex min-h-[40px] items-center justify-between rounded-lg px-3 py-2 text-sm transition-colors {{ $isUsers ? 'bg-white/12 text-white font-semibold' : 'text-[#FAF7F2]/75 font-medium hover:bg-white/8 hover:text-white' }}"
            >
                <div class="flex items-center gap-3">
                    <svg class="h-[18px] w-[18px] shrink-0 {{ $isUsers ? 'text-[#C0451B]' : 'text-[#FAF7F2]/60 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    <span>Kelola Pengguna</span>
                </div>
            </a>
        </div>

        <!-- Pintasan Etalase -->
        <div class="space-y-1 pt-4 border-t border-white/10">
            <p class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-[#FAF7F2]/50">
                Etalase
            </p>

            <a
                href="{{ route('home') }}"
                wire:navigate.hover
                class="group flex min-h-[40px] items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-[#FAF7F2]/75 hover:bg-white/8 hover:text-white transition-colors"
            >
                <div class="flex items-center gap-3">
                    <svg class="h-[18px] w-[18px] shrink-0 text-[#FAF7F2]/60 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                    </svg>
                    <span>Lihat Toko / Katalog</span>
                </div>
                <svg class="h-3.5 w-3.5 text-[#FAF7F2]/50 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
            </a>
        </div>

        <!-- Operational Queue Summary -->
        <div class="rounded-lg bg-white/8 border border-white/10 p-3.5 space-y-2.5">
            <div class="flex items-center justify-between text-xs">
                <span class="font-medium text-[#FAF7F2]">Status Antrean</span>
                @if ($pendingOrdersCount === 0 && $lowStockCount === 0)
                    <span class="rounded-full bg-[#E4EFE8]/20 px-2 py-0.5 text-[10px] font-medium text-[#E4EFE8]">
                        Terkendali
                    </span>
                @else
                    <span class="rounded-full bg-[#C0451B] px-2 py-0.5 text-[10px] font-semibold text-white">
                        Perlu Tindakan
                    </span>
                @endif
            </div>
            <div class="grid grid-cols-2 gap-2 text-[11px]">
                <a
                    href="{{ route('admin.orders', ['status' => 'menunggu']) }}"
                    wire:navigate.hover
                    class="rounded-md bg-white/8 hover:bg-white/14 px-2.5 py-2 transition-colors"
                >
                    <span class="block text-[10px] text-[#FAF7F2]/65">Menunggu</span>
                    <span class="mt-0.5 block text-sm font-semibold tabular-nums {{ $pendingOrdersCount > 0 ? 'text-[#FF9E7A]' : 'text-white' }}">
                        {{ $pendingOrdersCount }}
                    </span>
                </a>
                <a
                    href="{{ route('admin.products', ['filter' => 'low']) }}"
                    wire:navigate.hover
                    class="rounded-md bg-white/8 hover:bg-white/14 px-2.5 py-2 transition-colors"
                >
                    <span class="block text-[10px] text-[#FAF7F2]/65">Stok Tipis</span>
                    <span class="mt-0.5 block text-sm font-semibold tabular-nums {{ $lowStockCount > 0 ? 'text-[#FF9E7A]' : 'text-white' }}">
                        {{ $lowStockCount }}
                    </span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Bottom Admin Account & Logout -->
    <div class="shrink-0 border-t border-white/10 p-3.5 space-y-2.5">
        @auth
            <a
                href="{{ route('profile') }}"
                wire:navigate.hover
                title="Kelola Profil Administrator"
                class="flex items-center gap-3 rounded-lg bg-white/8 hover:bg-white/12 p-2.5 transition group"
            >
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FAF7F2] text-xs font-semibold text-[#16382B] uppercase">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p
                        class="truncate text-xs font-medium text-white"
                        x-data="{ name: @js(auth()->user()->name) }"
                        x-text="name"
                        x-on:profile-updated.window="name = $event.detail.name"
                    >{{ auth()->user()->name }}</p>
                    <p class="truncate text-[11px] text-[#FAF7F2]/60">{{ auth()->user()->email }}</p>
                </div>
            </a>
        @endauth

        <button
            type="button"
            wire:click="logout"
            class="flex min-h-[38px] w-full items-center justify-center gap-2 rounded-lg border border-white/15 bg-transparent py-2 text-xs font-medium text-[#FAF7F2]/80 hover:border-[#C0451B] hover:bg-[#C0451B] hover:text-white transition-colors"
        >
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
            <span>Logout</span>
        </button>
    </div>
</div>
