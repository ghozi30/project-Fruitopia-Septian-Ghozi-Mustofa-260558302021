<!-- Order Detail Modal -->
@if ($showDetailModal && $selectedOrder)
    <div
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overscroll-contain bg-[#16382B]/55 backdrop-blur-sm p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="order-detail-title"
        x-data="{
            init() { document.body.classList.add('overflow-hidden'); },
            destroy() { document.body.classList.remove('overflow-hidden'); }
        }"
        x-on:keydown.escape.window="$wire.closeDetailModal()"
    >
        <div
            x-on:click.outside="$wire.closeDetailModal()"
            class="relative w-full max-w-2xl rounded-2xl bg-white shadow-xl border border-[#E6DFD5] overflow-hidden"
        >
            <!-- Accent Bar -->
            <div class="h-1.5 w-full bg-gradient-to-r from-[#16382B] via-[#1F4A39] to-[#C0451B]" aria-hidden="true"></div>

            <!-- Modal Header -->
            <div class="flex items-center justify-between gap-3 border-b border-[#E6DFD5] bg-[#FAF7F2] px-4 sm:px-6 py-4">
                <div class="min-w-0">
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.14em] text-[#55635C]">Detail Pesanan Pembeli</span>
                    <h2 id="order-detail-title" class="truncate font-mono text-base sm:text-lg font-bold text-[#16382B]">
                        {{ $selectedOrder->order_number }}
                    </h2>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <x-order-status-badge :status="$selectedOrder->status" />

                    <button
                        type="button"
                        wire:click="closeDetailModal"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-[#55635C] hover:bg-[#E4EFE8] hover:text-[#16382B] transition"
                        aria-label="Tutup modal"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="p-4 sm:p-6 space-y-5 sm:space-y-6 max-h-[75vh] overflow-y-auto">
                <!-- Buyer & Shipping Details -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl bg-[#FAF7F2] border border-[#E6DFD5] p-4 text-xs">
                    <div class="space-y-1.5">
                        <p class="font-semibold uppercase tracking-[0.12em] text-[#55635C]">Data Pembeli</p>
                        <p class="text-sm font-bold text-[#16382B]">{{ $selectedOrder->user?->name ?? 'Pembeli' }}</p>
                        <p class="text-[#55635C] font-medium">{{ $selectedOrder->user?->email ?? '-' }}</p>
                        <p class="font-semibold text-[#16382B]">
                            HP Penerima: <span class="text-[#16382B] tabular-nums">{{ $selectedOrder->shipping_phone }}</span>
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <p class="font-semibold uppercase tracking-[0.12em] text-[#55635C]">Alamat Pengiriman Lengkap</p>
                        <p class="text-[#16382B]/85 font-medium leading-relaxed whitespace-pre-line">{{ $selectedOrder->shipping_address }}</p>
                        <p class="pt-1 font-semibold text-[#C0451B]">Metode: {{ $selectedOrder->payment_method }} (Bayar di Tempat)</p>
                    </div>
                </div>

                <!-- Itemized Fruits -->
                <div class="space-y-2.5">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.12em] text-[#55635C]">
                        Daftar Item Buah ({{ $selectedOrder->orderItems->sum('quantity') }} unit)
                    </h3>

                    <div class="divide-y divide-[#E6DFD5] rounded-xl border border-[#E6DFD5] px-4">
                        @foreach ($selectedOrder->orderItems as $item)
                            <div class="flex items-center justify-between gap-3 py-3.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg border border-[#E6DFD5] bg-[#E4EFE8] flex items-center justify-center">
                                        @if ($item->product && $item->product->imageUrl)
                                            <img src="{{ $item->product->imageUrl }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                        @else
                                            <x-application-logo class="h-6 w-6 opacity-80" />
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-[#16382B]">
                                            {{ $item->product?->name ?? 'Buah Fruitopia' }}
                                        </p>
                                        <p class="text-xs text-[#55635C] font-medium tabular-nums">
                                            {{ $item->quantity }} &times; {{ $item->formattedPrice }} <span class="text-[#55635C]/75">(harga snapshot)</span>
                                        </p>
                                    </div>
                                </div>

                                <span class="whitespace-nowrap text-sm font-bold text-[#16382B] tabular-nums">
                                    {{ $item->formattedSubtotal }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Total COD -->
                <div class="flex items-center justify-between gap-3 rounded-xl bg-[#E4EFE8] border border-[#D0E2D7] px-4 sm:px-5 py-4">
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-[0.12em] text-[#16382B]">Total Tagihan COD</span>
                        <span class="text-[11px] text-[#55635C]">Disiapkan tunai saat kurir tiba • Ongkos kirim gratis</span>
                    </div>
                    <span class="text-xl sm:text-2xl font-bold text-[#16382B] tabular-nums">{{ $selectedOrder->formattedTotalPrice }}</span>
                </div>
            </div>

            <!-- Modal Footer Actions -->
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2.5 border-t border-[#E6DFD5] bg-[#FAF7F2] px-4 sm:px-6 py-4">
                <button
                    type="button"
                    wire:click="closeDetailModal"
                    class="w-full sm:w-auto rounded-full border border-[#E6DFD5] bg-white px-5 py-2.5 sm:py-2 text-xs font-semibold text-[#16382B] hover:border-[#16382B] transition"
                >
                    Tutup
                </button>

                @if ($selectedOrder->isLocked())
                    <span class="inline-flex w-full sm:w-auto items-center justify-center gap-1.5 rounded-full border border-[#E6DFD5] bg-white px-4 py-2 text-xs font-semibold text-[#55635C]">
                        Pesanan Terkunci ({{ $selectedOrder->statusLabel }})
                    </span>
                @else
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        @if ($selectedOrder->canBeCancelledByAdmin())
                            <button
                                type="button"
                                wire:click="cancelOrder({{ $selectedOrder->id }})"
                                wire:confirm="Yakin ingin membatalkan pesanan {{ $selectedOrder->order_number }}? Stok buah akan dikembalikan otomatis."
                                wire:loading.attr="disabled"
                                wire:target="cancelOrder({{ $selectedOrder->id }}), advanceStatus({{ $selectedOrder->id }})"
                                class="rounded-full border border-[#C0451B]/30 bg-[#C0451B]/10 px-4 py-2.5 sm:py-2 text-xs font-semibold text-[#C0451B] hover:bg-[#C0451B] hover:text-white disabled:opacity-50 transition"
                            >
                                Batalkan Pesanan
                            </button>
                        @endif

                        @if ($selectedOrder->nextActionLabel())
                            <button
                                type="button"
                                wire:click="advanceStatus({{ $selectedOrder->id }})"
                                wire:loading.attr="disabled"
                                wire:target="cancelOrder({{ $selectedOrder->id }}), advanceStatus({{ $selectedOrder->id }})"
                                class="rounded-full bg-[#16382B] px-5 py-2.5 sm:py-2 text-xs font-semibold text-[#FAF7F2] hover:bg-[#10291F] disabled:opacity-50 transition"
                            >
                                {{ $selectedOrder->nextActionLabel() }}
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
