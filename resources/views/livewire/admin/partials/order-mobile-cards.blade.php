<!-- Mobile & Tablet Vertical Order Cards (< 1280px, 2 columns on tablet) -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 xl:hidden">
    @foreach ($orders as $order)
        @php
            $previewItems = $order->orderItems->take(2)->map(
                fn ($item) => ($item->product?->name ?? 'Buah Fruitopia').' × '.$item->quantity
            );
            $remainingItemsCount = max(0, $order->orderItems->count() - 2);
            $itemsPreviewText = $previewItems->isNotEmpty()
                ? $previewItems->implode(', ').($remainingItemsCount > 0 ? ', +'.$remainingItemsCount.' lainnya' : '')
                : 'Lihat rincian item buah';
            $cleanPhone = preg_replace('/[^0-9+]/', '', (string) $order->shipping_phone);
        @endphp

        <article
            wire:key="admin-order-card-{{ $order->id }}"
            class="flex flex-col overflow-hidden rounded-xl bg-white border border-[#E6DFD5]"
        >
            <!-- Card Header: Invoice, Date & Status -->
            <div class="flex items-start justify-between gap-3 border-b border-[#E6DFD5] bg-[#FAF7F2]/80 px-4 py-3">
                <div class="min-w-0">
                    <span class="inline-flex items-center rounded-md bg-white px-2 py-0.5 font-mono text-xs font-semibold text-[#16382B] border border-[#E6DFD5]">
                        {{ $order->order_number }}
                    </span>
                    <p class="mt-1 text-[11px] font-medium text-[#55635C] tabular-nums">
                        {{ $order->created_at?->format('d M Y, H:i') }}
                    </p>
                </div>
                <x-order-status-badge :status="$order->status" />
            </div>

            <!-- Card Body: Buyer Info + Fruit & COD Summary -->
            <div class="flex flex-1 flex-col justify-between p-4 gap-3">
                <div class="space-y-3">
                    <div class="flex items-start gap-2.5">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#E4EFE8] border border-[#D0E2D7] text-[#16382B] text-xs font-bold uppercase">
                            {{ mb_substr($order->user?->name ?? 'P', 0, 1) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                                <span class="truncate text-sm font-semibold text-[#16382B]">
                                    {{ $order->user?->name ?? 'Pembeli' }}
                                </span>
                                @if ($cleanPhone !== '')
                                    <a
                                        href="tel:{{ $cleanPhone }}"
                                        class="text-xs font-semibold text-[#16382B] underline decoration-[#D0E2D7] underline-offset-2 hover:text-[#C0451B] tabular-nums"
                                    >
                                        {{ $order->shipping_phone }}
                                    </a>
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-[#55635C] leading-relaxed line-clamp-2" title="{{ $order->shipping_address }}">
                                {{ $order->shipping_address }}
                            </p>
                        </div>
                    </div>

                    <!-- Item Preview & COD Total -->
                    <div class="rounded-lg border border-[#E6DFD5] bg-[#FAF7F2] px-3 py-2.5 flex items-center justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-[#16382B]" title="{{ $itemsPreviewText }}">
                                {{ $itemsPreviewText }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-[#55635C] tabular-nums">
                                {{ $order->orderItems->sum('quantity') }} unit ({{ $order->orderItems->count() }} jenis) &bull;
                                <span class="font-semibold text-[#C0451B]">{{ $order->payment_method }}</span>
                            </p>
                        </div>
                        <span class="shrink-0 text-sm font-bold text-[#16382B] tabular-nums">
                            {{ $order->formattedTotalPrice }}
                        </span>
                    </div>
                </div>

                <!-- Card Action Footer -->
                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                    <button
                        type="button"
                        wire:click="viewDetail({{ $order->id }})"
                        class="inline-flex min-h-[38px] items-center gap-1 rounded-full border border-[#E6DFD5] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#16382B] hover:border-[#16382B] transition"
                    >
                        <span>Lihat Rincian</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>

                    @if ($order->isLocked())
                        <span class="inline-flex min-h-[38px] items-center gap-1.5 rounded-full border border-[#E6DFD5] bg-[#FAF7F2] px-3 py-1.5 text-xs font-medium text-[#55635C]">
                            <svg class="h-3.5 w-3.5 text-[#55635C]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <span>Terkunci</span>
                        </span>
                    @else
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($order->canBeCancelledByAdmin())
                                <button
                                    type="button"
                                    wire:click="cancelOrder({{ $order->id }})"
                                    wire:confirm="Yakin ingin membatalkan pesanan {{ $order->order_number }}? Stok buah akan dikembalikan otomatis."
                                    wire:loading.attr="disabled"
                                    wire:target="cancelOrder({{ $order->id }})"
                                    class="inline-flex min-h-[38px] items-center justify-center rounded-full border border-[#C0451B]/30 bg-[#C0451B]/10 px-3 py-1.5 text-xs font-semibold text-[#C0451B] hover:bg-[#C0451B] hover:text-white disabled:opacity-60 transition"
                                >
                                    Batalkan
                                </button>
                            @endif

                            @if ($order->nextActionLabel())
                                <button
                                    type="button"
                                    wire:click="advanceStatus({{ $order->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="advanceStatus({{ $order->id }})"
                                    class="inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-full bg-[#16382B] px-4 py-1.5 text-xs font-semibold text-[#FAF7F2] hover:bg-[#10291F] disabled:opacity-60 transition"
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
                        </div>
                    @endif
                </div>
            </div>
        </article>
    @endforeach
</div>
