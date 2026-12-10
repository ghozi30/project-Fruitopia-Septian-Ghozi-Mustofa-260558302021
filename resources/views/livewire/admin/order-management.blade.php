<div class="space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="font-display text-3xl font-normal text-[#16382B] tracking-tight">
                Kelola Pesanan &amp; Status Pengiriman COD
            </h2>
            <p class="mt-0.5 text-xs sm:text-sm text-[#55635C]">
                Proses pesanan masuk secara berurutan, pantau alamat pembeli, dan jaga akurasi stok buah.
            </p>
        </div>
    </div>

    <!-- Floating 5s Feedback / Error Alert -->
    <x-floating-notice
        :message="$feedbackMessage ?? $errors->first('order')"
        :type="$feedbackType === 'success' && ! $errors->has('order') ? 'success' : 'warning'"
        :dismiss="$feedbackMessage ? 'dismissFeedback' : null"
    />

    <!-- Status Filter Tabs -->
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:flex xl:flex-wrap xl:items-center gap-1.5 rounded-xl bg-white border border-[#E6DFD5] p-2">
        @foreach (\App\Livewire\Admin\OrderManagement::STATUS_TABS as $tabKey => $tabLabel)
            @php
                $isActiveTab = $statusFilter === $tabKey;
                $tabCount = $statusCounts[$tabKey] ?? 0;
            @endphp

            <button
                type="button"
                wire:click="$set('statusFilter', '{{ $tabKey }}')"
                class="inline-flex items-center justify-between xl:justify-center gap-2 rounded-full px-3.5 py-2 xl:py-1.5 text-xs sm:text-sm font-medium transition-colors {{ $isActiveTab ? 'bg-[#16382B] text-[#FAF7F2]' : 'text-[#55635C] hover:bg-[#E4EFE8] hover:text-[#16382B]' }}"
            >
                <span>{{ $tabLabel }}</span>
                <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold tabular-nums {{ $isActiveTab ? 'bg-white/20 text-white' : ($tabKey === 'menunggu' && $tabCount > 0 ? 'bg-[#C0451B] text-white' : 'bg-[#FAF7F2] text-[#16382B]') }}">
                    {{ $tabCount }}
                </span>
            </button>
        @endforeach
    </div>

    <!-- Search Bar -->
    <div class="rounded-xl bg-white border border-[#E6DFD5] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative flex-1 max-w-md">
            <label for="admin-order-search" class="sr-only">Cari nomor pesanan atau nama pembeli</label>
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#55635C]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
            <input
                id="admin-order-search"
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nomor pesanan (INV-...) atau nama pembeli..."
                class="block w-full rounded-md border-[#E6DFD5] bg-[#FAF7F2] pl-10 pr-10 py-2 text-xs sm:text-sm text-[#16382B] placeholder-[#55635C] focus:border-[#16382B] focus:ring-[#16382B]"
            >
            @if ($search !== '')
                <button
                    type="button"
                    wire:click="$set('search', '')"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#55635C] hover:text-[#16382B] transition"
                    title="Hapus pencarian"
                    aria-label="Hapus pencarian"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            @endif
        </div>

        @if ($search !== '' || $statusFilter !== 'all')
            <button
                type="button"
                wire:click="resetFilters"
                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#E6DFD5] bg-white px-4 py-2 text-xs font-medium text-[#C0451B] hover:border-[#C0451B] transition"
            >
                <span>Reset Filter</span>
            </button>
        @endif
    </div>

    <!-- Real-Time Orders List (Mobile Cards + Desktop Table) -->
    <div @if (! $showDetailModal) wire:poll.30s.visible @endif class="space-y-4">
        <div
            wire:key="orders-pending-sync-{{ (int) ($statusCounts[\App\Models\Order::STATUS_MENUNGGU] ?? 0) }}"
            x-data
            x-init="window.dispatchEvent(new CustomEvent('admin-pending-orders-sync', {
                detail: {
                    count: {{ (int) ($statusCounts[\App\Models\Order::STATUS_MENUNGGU] ?? 0) }},
                    actionUrl: '{{ route('admin.orders', ['status' => \App\Models\Order::STATUS_MENUNGGU]) }}'
                }
            }))"
            class="hidden"
            aria-hidden="true"
        ></div>

        @if ($orders->isEmpty())
            <div class="rounded-xl bg-white border border-[#E6DFD5] px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#E4EFE8] border border-[#D0E2D7] text-[#16382B]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                    </svg>
                </div>
                <h3 class="mt-4 font-display text-2xl font-normal text-[#16382B]">Tidak ada pesanan ditemukan</h3>
                <p class="mt-1 text-xs sm:text-sm text-[#55635C] max-w-sm mx-auto">
                    Belum ada pesanan yang sesuai dengan pencarian atau filter status saat ini.
                </p>
            </div>
        @else
            @include('livewire.admin.partials.order-mobile-cards')

            <!-- Desktop Table (>= 1280px) -->
            <div class="hidden xl:block overflow-hidden rounded-xl bg-white border border-[#E6DFD5]">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E6DFD5] text-left text-sm">
                        <thead class="bg-[#FAF7F2] text-[11px] font-semibold uppercase tracking-[0.12em] text-[#55635C]">
                            <tr>
                                <th scope="col" class="px-6 py-4">No. Pesanan &amp; Waktu</th>
                                <th scope="col" class="px-5 py-4">Pembeli &amp; Kontak</th>
                                <th scope="col" class="px-5 py-4">Item &amp; Total COD</th>
                                <th scope="col" class="px-5 py-4">Status</th>
                                <th scope="col" class="px-6 py-4 text-right">Aksi Berurutan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E6DFD5] bg-white">
                            @foreach ($orders as $order)
                                @php
                                    $previewItems = $order->orderItems->take(2)->map(
                                        fn ($item) => ($item->product?->name ?? 'Buah Fruitopia').' × '.$item->quantity
                                    );
                                    $remainingItemsCount = max(0, $order->orderItems->count() - 2);
                                    $itemsPreviewText = $previewItems->isNotEmpty()
                                        ? $previewItems->implode(', ').($remainingItemsCount > 0 ? ', +'.$remainingItemsCount.' lainnya' : '')
                                        : '';
                                @endphp

                                <tr wire:key="admin-order-{{ $order->id }}" class="hover:bg-[#FAF7F2]/70 transition-colors group">
                                    <!-- Order Number & Date -->
                                    <td class="px-6 py-4 align-top whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5 rounded-md bg-[#FAF7F2] px-2 py-0.5 font-mono text-xs font-semibold text-[#16382B] border border-[#E6DFD5]">
                                            {{ $order->order_number }}
                                        </div>
                                        <div class="mt-1 text-xs text-[#55635C] font-medium tabular-nums">
                                            {{ $order->created_at?->format('d M Y, H:i') }}
                                        </div>
                                        <button
                                            type="button"
                                            wire:click="viewDetail({{ $order->id }})"
                                            class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#16382B] hover:text-[#C0451B] group-hover:translate-x-0.5 transition"
                                        >
                                            <span>Lihat Rincian</span>
                                            <span aria-hidden="true">&rarr;</span>
                                        </button>
                                    </td>

                                    <!-- Buyer & Phone -->
                                    <td class="px-5 py-4 align-top">
                                        <div class="flex items-start gap-2.5">
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#E4EFE8] text-[#16382B] text-xs font-bold uppercase border border-[#D0E2D7]">
                                                {{ mb_substr($order->user?->name ?? 'P', 0, 1) }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-semibold text-sm text-[#16382B] truncate">
                                                    {{ $order->user?->name ?? 'Pembeli' }}
                                                </div>
                                                <div class="text-xs font-medium text-[#55635C] mt-0.5 tabular-nums">
                                                    {{ $order->shipping_phone }}
                                                </div>
                                                <div class="mt-1 max-w-xs truncate text-xs text-[#55635C]/80 leading-relaxed" title="{{ $order->shipping_address }}">
                                                    {{ $order->shipping_address }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Item Summary & Total COD -->
                                    <td class="px-5 py-4 align-top">
                                        <div class="text-base font-bold text-[#16382B] tabular-nums whitespace-nowrap">
                                            {{ $order->formattedTotalPrice }}
                                        </div>
                                        @if ($itemsPreviewText !== '')
                                            <div class="mt-0.5 max-w-[240px] truncate text-xs font-medium text-[#16382B]/85" title="{{ $itemsPreviewText }}">
                                                {{ $itemsPreviewText }}
                                            </div>
                                        @endif
                                        <div class="mt-0.5 text-xs text-[#55635C] whitespace-nowrap">
                                            {{ $order->orderItems->sum('quantity') }} unit ({{ $order->orderItems->count() }} jenis buah) &bull;
                                            <span class="font-semibold text-[#C0451B]">{{ $order->payment_method }}</span>
                                        </div>
                                    </td>

                                    <!-- Status Badge -->
                                    <td class="px-5 py-4 align-top whitespace-nowrap">
                                        <x-order-status-badge :status="$order->status" />
                                    </td>

                                    <!-- Sequential Actions / Locked State -->
                                    <td class="px-6 py-4 align-top text-right whitespace-nowrap">
                                        @if ($order->isLocked())
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FAF7F2] px-3 py-1.5 text-xs font-medium text-[#55635C] border border-[#E6DFD5]">
                                                <svg class="h-3.5 w-3.5 text-[#55635C]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                                </svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @else
                                            <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                                @if ($order->nextActionLabel())
                                                    <button
                                                        type="button"
                                                        wire:click="advanceStatus({{ $order->id }})"
                                                        wire:loading.attr="disabled"
                                                        wire:target="advanceStatus({{ $order->id }})"
                                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#16382B] px-4 py-2 text-xs font-semibold text-[#FAF7F2] hover:bg-[#10291F] disabled:opacity-60 transition"
                                                    >
                                                        <span wire:loading.remove wire:target="advanceStatus({{ $order->id }})">
                                                            {{ $order->nextActionLabel() }}
                                                        </span>
                                                        <span wire:loading.inline-flex wire:target="advanceStatus({{ $order->id }})" class="items-center gap-1.5">
                                                            <svg class="h-3.5 w-3.5 animate-spin text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                                            </svg>
                                                            <span>Memproses...</span>
                                                        </span>
                                                    </button>
                                                @endif

                                                @if ($order->canBeCancelledByAdmin())
                                                    <button
                                                        type="button"
                                                        wire:click="cancelOrder({{ $order->id }})"
                                                        wire:confirm="Yakin ingin membatalkan pesanan {{ $order->order_number }}? Stok buah akan dikembalikan otomatis."
                                                        wire:loading.attr="disabled"
                                                        wire:target="cancelOrder({{ $order->id }})"
                                                        class="inline-flex items-center gap-1 rounded-full border border-[#C0451B]/30 bg-[#C0451B]/10 px-3.5 py-2 text-xs font-semibold text-[#C0451B] hover:bg-[#C0451B] hover:text-white disabled:opacity-60 transition"
                                                    >
                                                        <span>Batalkan</span>
                                                    </button>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($orders->hasPages())
                <div class="rounded-xl border border-[#E6DFD5] bg-white px-4 sm:px-6 py-4">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>

    @include('livewire.admin.partials.order-detail-modal')
</div>
