@php
    $hour = (int) now()->hour;
    $greeting = match(true) {
        $hour >= 4 && $hour < 11 => 'Pagi',
        $hour >= 11 && $hour < 15 => 'Siang',
        $hour >= 15 && $hour < 18 => 'Sore',
        default => 'Malam',
    };

    $monthlyValues = $monthlySalesChart['values'] ?? array_fill(0, 12, 0);
    $monthlyLabels = $monthlySalesChart['labels'] ?? [];
    $currentMonthIndex = max(0, min(11, ((int) now()->month) - 1));
    $currentMonthLabel = $monthlyLabels[$currentMonthIndex] ?? '';
    $currentMonthRevenue = (int) ($monthlyValues[$currentMonthIndex] ?? 0);
    $formattedCurrentMonthRevenue = 'Rp '.number_format($currentMonthRevenue, 0, ',', '.');

    $peakMonthValue = ! empty($monthlyValues) ? max($monthlyValues) : 0;
    $peakMonthIndex = $peakMonthValue > 0 ? (int) array_search($peakMonthValue, $monthlyValues, true) : null;
    $peakMonthLabel = $peakMonthIndex !== null ? ($monthlyLabels[$peakMonthIndex] ?? null) : null;
    $formattedPeakMonthRevenue = 'Rp '.number_format((int) $peakMonthValue, 0, ',', '.');

    $activeSalesMonthsCount = count(array_filter($monthlyValues, fn (int $val): bool => $val > 0));

    $outOfStockItemsCount = $lowStockProducts->filter(fn ($item): bool => $item->isOutOfStock())->count();
    $criticalLowItemsCount = $lowStockProducts->count() - $outOfStockItemsCount;
@endphp

<div class="space-y-6">
    <!-- Real-Time Operational Overview & Low-Stock Queue -->
    <div wire:poll.30s.visible class="space-y-6">
        <!-- Live Pending Order Watcher (Triggers Persistent Admin Notification on New Incoming Order) -->
        <div
            wire:key="admin-pending-sync-{{ $pendingOrdersCount }}"
            x-data
            x-init="
                window.dispatchEvent(new CustomEvent('admin-pending-orders-sync', {
                    detail: {
                        count: {{ (int) $pendingOrdersCount }},
                        actionUrl: '{{ route('admin.orders', ['status' => 'menunggu']) }}'
                    }
                }));
            "
            class="hidden"
            aria-hidden="true"
        ></div>

        <!-- Asymmetric Top Row: Sunlit Orchard Hero (7 cols) + Warm Honey Revenue Ledger (5 cols) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Left: Soft Sage Operational Greeting & Direct Actions -->
            <section class="lg:col-span-7 rounded-xl bg-[#E4EFE8] text-[#16382B] p-6 sm:p-7 border border-[#D0E2D7] flex flex-col justify-between gap-6">
                <div class="space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2.5 text-xs text-[#55635C]">
                        <span class="font-medium text-[#16382B]">
                            {{ now()->translatedFormat('l, d F Y') }}
                        </span>
                    </div>

                    <h2 class="font-display text-3xl sm:text-4xl font-normal tracking-tight text-[#16382B] leading-tight">
                        Selamat {{ $greeting }}, {{ auth()->user()->name }}
                    </h2>

                    <p class="text-xs sm:text-sm text-[#55635C] max-w-xl leading-relaxed">
                        Pantau arus kas pesanan selesai, proses antrean konfirmasi COD, dan jaga ketersediaan stok buah harian dari satu meja kerja.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a
                        href="{{ route('admin.orders') }}"
                        wire:navigate.hover
                        class="inline-flex min-h-[42px] items-center gap-2 rounded-full bg-[#C0451B] hover:bg-[#C94B20] px-5 py-2.5 text-xs sm:text-sm font-semibold text-white transition-colors"
                    >
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                        </svg>
                        <span>Kelola Pesanan</span>
                        @if ($pendingOrdersCount > 0)
                            <span class="tabular-nums rounded-full bg-white px-2 py-0.5 text-[11px] font-bold text-[#C0451B]">
                                {{ $pendingOrdersCount }}
                            </span>
                        @endif
                    </a>

                    <a
                        href="{{ route('admin.products') }}"
                        wire:navigate.hover
                        class="inline-flex min-h-[42px] items-center gap-2 rounded-full border border-[#D0E2D7] bg-white hover:border-[#16382B] px-5 py-2.5 text-xs sm:text-sm font-medium text-[#16382B] transition-colors"
                    >
                        <svg class="h-4 w-4 text-[#16382B] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                        <span>Kelola Produk &amp; Stok</span>
                    </a>
                </div>
            </section>

            <!-- Right: Pure White Flagship Revenue Ledger -->
            <section class="lg:col-span-5 rounded-xl bg-white border border-[#E6DFD5] p-6 sm:p-7 flex flex-col justify-between gap-5">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#55635C]">
                            Total Pendapatan (Selesai)
                        </p>
                        <p
                            class="mt-2 truncate text-3xl sm:text-4xl font-semibold tracking-tight text-[#16382B] tabular-nums"
                            data-stat="completed-revenue"
                        >
                            {{ $formattedCompletedRevenue }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E4EFE8] text-[#16382B] border border-[#D0E2D7]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-4 border-t border-amber-300/50">
                    <div class="rounded-xl bg-[#FFFDF9]/90 border border-amber-200/90 px-3.5 py-2.5">
                        <span class="block text-[11px] font-semibold text-slate-600">Selesai Hari Ini</span>
                        <strong class="mt-0.5 block text-sm sm:text-base font-extrabold text-emerald-800 tabular-nums">
                            {{ $formattedTodayCompletedRevenue }}
                        </strong>
                    </div>
                    <div class="rounded-xl bg-[#FFFDF9]/90 border border-amber-200/90 px-3.5 py-2.5">
                        <span class="block text-[11px] font-semibold text-slate-600">Bulan {{ $currentMonthLabel }}</span>
                        <strong class="mt-0.5 block text-sm sm:text-base font-extrabold text-slate-900 tabular-nums">
                            {{ $formattedCurrentMonthRevenue }}
                        </strong>
                    </div>
                </div>
            </section>
        </div>

        <!-- 3 Operational Pulse Cards (60% White Surface + 10% Citrus Alerts) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            <!-- Pulse 1: Pesanan Hari Ini -->
            <article class="rounded-xl bg-white border border-[#E6DFD5] p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#55635C]">
                            Pesanan Hari Ini
                        </p>
                        <p
                            class="mt-2 text-3xl sm:text-4xl font-semibold tracking-tight text-[#16382B] tabular-nums"
                            data-stat="today-orders"
                        >
                            {{ $todayOrdersCount }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E4EFE8] text-[#16382B] border border-[#D0E2D7]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="pt-3 border-t border-[#E6DFD5] flex items-center justify-between text-xs">
                    <span class="text-[#55635C]">Semua status pesanan masuk hari ini</span>
                    <a
                        href="{{ route('admin.orders') }}"
                        wire:navigate.hover
                        class="font-semibold text-[#16382B] hover:text-[#C0451B] underline-offset-4 hover:underline"
                    >
                        Riwayat
                    </a>
                </div>
            </article>

            <!-- Pulse 2: Pesanan Menunggu -->
            <article class="rounded-xl bg-white border {{ $pendingOrdersCount > 0 ? 'border-[#C0451B]/50' : 'border-[#E6DFD5]' }} p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#55635C]">
                                Pesanan Menunggu
                            </p>
                            @if ($pendingOrdersCount > 0)
                                <span class="rounded-full bg-[#C0451B] px-2 py-0.5 text-[10px] font-semibold text-white">
                                    Prioritas
                                </span>
                            @endif
                        </div>
                        <p
                            class="mt-2 text-3xl sm:text-4xl font-semibold tracking-tight tabular-nums {{ $pendingOrdersCount > 0 ? 'text-[#C0451B]' : 'text-[#16382B]' }}"
                            data-stat="pending-orders"
                        >
                            {{ $pendingOrdersCount }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $pendingOrdersCount > 0 ? 'bg-[#C0451B]/10 text-[#C0451B] border border-[#C0451B]/25' : 'bg-[#E4EFE8] text-[#16382B] border border-[#D0E2D7]' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="pt-3 border-t border-[#E6DFD5] flex items-center justify-between text-xs">
                    <span class="text-[#55635C]">
                        {{ $pendingOrdersCount > 0 ? 'Menunggu konfirmasi pengiriman' : 'Tidak ada antrean tertunda' }}
                    </span>
                    <a
                        href="{{ route('admin.orders', ['status' => 'menunggu']) }}"
                        wire:navigate.hover
                        class="font-semibold {{ $pendingOrdersCount > 0 ? 'text-[#C0451B]' : 'text-[#16382B]' }} hover:underline underline-offset-4"
                    >
                        Buka
                    </a>
                </div>
            </article>

            <!-- Pulse 3: Produk Stok Menipis -->
            <article class="rounded-xl bg-white border {{ $lowStockCount > 0 ? 'border-[#C0451B]/50' : 'border-[#E6DFD5]' }} p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#55635C]">
                                Produk Stok Menipis
                            </p>
                            @if ($lowStockCount > 0)
                                <span class="rounded-full bg-[#C0451B]/15 px-2 py-0.5 text-[10px] font-semibold text-[#C0451B]">
                                    Atensi Gudang
                                </span>
                            @endif
                        </div>
                        <p
                            class="mt-2 text-3xl sm:text-4xl font-semibold tracking-tight tabular-nums {{ $lowStockCount > 0 ? 'text-[#C0451B]' : 'text-[#16382B]' }}"
                            data-stat="low-stock-count"
                        >
                            {{ $lowStockCount }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $lowStockCount > 0 ? 'bg-[#C0451B]/10 text-[#C0451B] border border-[#C0451B]/25' : 'bg-[#E4EFE8] text-[#16382B] border border-[#D0E2D7]' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </div>
                </div>
                <div class="pt-3 border-t border-[#E6DFD5] flex items-center justify-between text-xs">
                    <span class="text-[#55635C] truncate">Ambang stok &le; {{ \App\Models\Product::LOW_STOCK_THRESHOLD }} buah</span>
                    <a
                        href="{{ route('admin.products', ['filter' => 'low']) }}"
                        wire:navigate.hover
                        class="font-semibold {{ $lowStockCount > 0 ? 'text-[#C0451B]' : 'text-[#16382B]' }} hover:underline underline-offset-4 shrink-0"
                    >
                        Restok
                    </a>
                </div>
            </article>
        </div>

        @include('livewire.admin.partials.dashboard-analytics')

        <!-- Warehouse Restock Action Queue (Low-Stock Products) -->
        <section class="rounded-xl bg-white border border-[#E6DFD5] overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#D0E2D7] px-5 sm:px-6 py-4 bg-[#E4EFE8]">
                <div class="flex items-start sm:items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $lowStockProducts->isNotEmpty() ? 'bg-[#C0451B]/15 text-[#C0451B] border border-[#C0451B]/30' : 'bg-white text-[#16382B] border border-[#D0E2D7]' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm sm:text-base font-semibold text-[#16382B]">
                                Peringatan Produk Berstok Menipis (&le; {{ \App\Models\Product::LOW_STOCK_THRESHOLD }} Buah)
                            </h3>
                            @if ($outOfStockItemsCount > 0)
                                <span class="tabular-nums rounded-full bg-[#C0451B] px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                    {{ $outOfStockItemsCount }} habis
                                </span>
                            @endif
                            @if ($criticalLowItemsCount > 0)
                                <span class="tabular-nums rounded-full bg-white border border-[#C0451B]/40 px-2.5 py-0.5 text-[11px] font-semibold text-[#C0451B]">
                                    {{ $criticalLowItemsCount }} menipis
                                </span>
                            @endif
                        </div>
                        <p class="mt-0.5 text-xs text-[#55635C]">
                            Daftar prioritas buah aktif yang perlu segera dipasok ulang.
                        </p>
                    </div>
                </div>

                <a
                    href="{{ route('admin.products') }}"
                    wire:navigate.hover
                    class="inline-flex min-h-[38px] items-center gap-2 self-start sm:self-auto rounded-full bg-[#16382B] px-4 py-2 text-xs font-medium text-[#FAF7F2] hover:bg-[#10291F] transition-colors shrink-0"
                >
                    <span>Kelola Stok Produk</span>
                </a>
            </div>

            @if ($lowStockProducts->isEmpty())
                <div class="px-6 py-12 text-center bg-[#F4FAF6]/60">
                    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800 border border-emerald-300/80">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <p class="mt-3 text-sm sm:text-base font-extrabold text-emerald-950">
                        Seluruh stok buah mencukupi!
                    </p>
                    <p class="mt-1 text-xs text-slate-600 max-w-sm mx-auto">
                        Tidak ada produk aktif dengan sisa stok di bawah ambang batas minimum ({{ \App\Models\Product::LOW_STOCK_THRESHOLD }} unit).
                    </p>
                </div>
            @else
                <div class="divide-y divide-[#DCEEE2]">
                    @foreach ($lowStockProducts as $lowProduct)
                        @php
                            $filledBars = max(0, min(5, (int) $lowProduct->stock));
                        @endphp
                        <div
                            wire:key="low-stock-{{ $lowProduct->id }}"
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-5 sm:px-6 py-4 hover:bg-[#EDF7F0] transition-colors"
                        >
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl border border-[#C6E3D2] bg-[#FFFDF8] flex items-center justify-center">
                                    @if ($lowProduct->imageUrl)
                                        <img
                                            src="{{ $lowProduct->imageUrl }}"
                                            alt="{{ $lowProduct->name }}"
                                            width="48"
                                            height="48"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover"
                                        >
                                    @else
                                        <x-application-logo class="h-6 w-6 opacity-75" />
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-emerald-950">
                                        {{ $lowProduct->name }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-600 tabular-nums">
                                        Harga satuan: <span class="font-bold text-slate-900">{{ $lowProduct->formattedPrice }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between sm:justify-end gap-3 sm:gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="hidden md:flex items-center gap-1" aria-hidden="true" title="Sisa {{ $lowProduct->stock }} dari ambang {{ \App\Models\Product::LOW_STOCK_THRESHOLD }} unit">
                                        @for ($step = 1; $step <= 5; $step++)
                                            <span class="h-2.5 w-1.5 rounded-sm {{ $step <= $filledBars ? 'bg-amber-500' : ($lowProduct->isOutOfStock() ? 'bg-rose-300' : 'bg-[#CFE5D8]') }}"></span>
                                        @endfor
                                    </div>

                                    @if ($lowProduct->isOutOfStock())
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-rose-100 px-2.5 py-1 text-xs font-extrabold text-rose-900 border border-rose-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-600" aria-hidden="true"></span>
                                            <span>Habis (Sisa 0)</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-100 px-2.5 py-1 text-xs font-extrabold text-amber-950 border border-amber-300 tabular-nums">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>
                                            <span>Stok Menipis: {{ $lowProduct->stock }} buah</span>
                                        </span>
                                    @endif
                                </div>

                                <a
                                    href="{{ route('admin.products', ['q' => $lowProduct->name]) }}"
                                    wire:navigate.hover
                                    class="inline-flex min-h-[38px] items-center justify-center rounded-xl border border-[#B5DAC5] bg-[#FFFDF8] px-3.5 py-1.5 text-xs font-extrabold text-emerald-950 hover:bg-emerald-700 hover:text-white hover:border-emerald-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 transition-colors"
                                >
                                    Tambah Stok
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
