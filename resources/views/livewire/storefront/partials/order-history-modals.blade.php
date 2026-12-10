    <!-- Cancel Order Confirmation Modal -->
    @if ($showCancelModal)
        <div
            x-data
            x-on:keydown.escape.window="$wire.closeCancelModal()"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#1A362D]/45 backdrop-blur-sm p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="cancel-modal-title"
        >
            <div
                x-on:click.outside="$wire.closeCancelModal()"
                class="relative w-full max-w-md rounded-xl bg-white border border-[#E6DFD3] overflow-hidden"
            >
                <!-- Modal Header -->
                <div class="flex items-start justify-between gap-4 px-6 pt-6 pb-4 border-b border-[#E6DFD3]">
                    <div>
                        <span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#C0451B]">
                            Konfirmasi Pembatalan
                        </span>
                        <h3 id="cancel-modal-title" class="font-display text-2xl font-normal text-[#1A362D] mt-0.5">
                            Batalkan Pesanan Ini?
                        </h3>
                    </div>

                    <button
                        type="button"
                        wire:click="closeCancelModal"
                        wire:loading.attr="disabled"
                        wire:target="confirmCancelOrder, cancelOrder"
                        class="rounded-md p-1.5 text-[#5C6660] hover:bg-[#FAF6F0] hover:text-[#1A362D] transition"
                        aria-label="Tutup modal konfirmasi pembatalan"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <p class="text-sm text-[#5C6660] leading-relaxed">
                        Apakah Anda yakin ingin membatalkan pesanan berikut? Tindakan ini tidak dapat diurungkan setelah dikonfirmasi.
                    </p>

                    <!-- Invoice Highlight Box -->
                    <div class="rounded-lg border border-[#E6DFD3] bg-[#FAF6F0] px-4 py-3 flex items-center justify-between gap-3">
                        <div>
                            <span class="block text-[10px] font-semibold uppercase tracking-[0.14em] text-[#5C6660]">Nomor Invoice</span>
                            <span class="font-mono text-sm font-semibold text-[#1A362D]">{{ $cancellingOrderNumber }}</span>
                        </div>
                        @if (filled($cancellingOrderTotal))
                            <div class="text-right">
                                <span class="block text-[10px] font-semibold uppercase tracking-[0.14em] text-[#5C6660]">Total COD</span>
                                <span class="text-sm font-semibold text-[#1A362D] tabular-nums">{{ $cancellingOrderTotal }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Auto Stock Restore Info Box -->
                    <div class="flex items-start gap-2.5 rounded-lg border border-[#D2DFD6] bg-[#E6EFE9] px-4 py-3 text-xs text-[#1A362D]">
                        <svg class="h-4 w-4 shrink-0 mt-0.5 text-[#1A362D]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <span>Stok buah dari pesanan ini akan <strong>dikembalikan secara otomatis</strong> ke katalog Fruitopia.</span>
                    </div>

                    <!-- Modal Actions -->
                    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-3 border-t border-[#E6DFD3]">
                        <button
                            type="button"
                            wire:click="closeCancelModal"
                            wire:loading.attr="disabled"
                            wire:target="confirmCancelOrder, cancelOrder"
                            class="inline-flex items-center justify-center rounded-full border border-[#E6DFD3] bg-white px-5 py-2.5 text-xs font-medium text-[#1A362D] hover:border-[#1A362D] disabled:opacity-50 transition"
                        >
                            Batal
                        </button>

                        <button
                            type="button"
                            wire:click="confirmCancelOrder"
                            wire:loading.attr="disabled"
                            wire:target="confirmCancelOrder, cancelOrder"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-[#C0451B] px-5 py-2.5 text-xs font-medium text-white hover:bg-[#C24E2D] focus:outline-none focus:ring-2 focus:ring-[#C0451B] focus:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed transition"
                        >
                            <span wire:loading.remove wire:target="confirmCancelOrder, cancelOrder">Ya, Batalkan Pesanan</span>
                            <span wire:loading.inline-flex wire:target="confirmCancelOrder, cancelOrder" class="items-center gap-2">
                                <svg class="h-3.5 w-3.5 animate-spin text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                <span>Membatalkan...</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Star Rating & Review Modal -->
    @if ($showReviewModal)
        @php
            $ratingLabels = [
                1 => 'Kurang Memuaskan',
                2 => 'Cukup Segar',
                3 => 'Segar & Baik',
                4 => 'Manis & Segar',
                5 => 'Sangat Segar & Sempurna',
            ];
        @endphp
        <div
            x-data
            x-on:keydown.escape.window="$wire.closeReviewModal()"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#1A362D]/45 backdrop-blur-sm p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="review-modal-title"
        >
            <div
                x-on:click.outside="$wire.closeReviewModal()"
                class="relative w-full max-w-lg rounded-xl bg-white border border-[#E6DFD3] overflow-hidden"
            >
                <!-- Modal Header -->
                <div class="flex items-center justify-between gap-4 border-b border-[#D2DFD6] bg-[#E6EFE9] px-6 py-4">
                    <div>
                        <span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-[#5C6660]">
                            Pesanan {{ $reviewOrderNumber }} &middot; Selesai
                        </span>
                        <h2 id="review-modal-title" class="font-display text-2xl font-normal text-[#1A362D]">
                            Beri Ulasan: {{ $reviewProductName }}
                        </h2>
                    </div>

                    <button
                        type="button"
                        wire:click="closeReviewModal"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-md text-[#5C6660] hover:bg-white hover:text-[#1A362D] transition"
                        aria-label="Tutup modal ulasan"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Modal Form -->
                <form wire:submit="submitReview" class="p-6 space-y-5">
                    <!-- 1-5 Star Selector -->
                    <div class="space-y-2.5">
                        <span id="review-rating-label" class="block text-xs font-medium text-[#1A362D]">
                            Pilih Rating Kesegaran Buah (1 - 5 Bintang)
                        </span>
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="inline-flex items-center gap-1.5" role="radiogroup" aria-labelledby="review-rating-label">
                                @for ($i = 1; $i <= 5; $i++)
                                    @php
                                        $isActiveStar = $i <= $rating;
                                    @endphp
                                    <button
                                        wire:key="review-star-{{ $i }}-{{ $isActiveStar ? 'active' : 'inactive' }}"
                                        type="button"
                                        wire:click="setRating({{ $i }})"
                                        aria-checked="{{ $i === $rating ? 'true' : 'false' }}"
                                        role="radio"
                                        class="group rounded-lg p-2 transition border {{ $isActiveStar ? 'bg-[#C0451B]/10 border-[#C0451B]/40' : 'bg-[#FAF6F0] border-[#E6DFD3] hover:border-[#C0451B]/40' }}"
                                        aria-label="Pilih {{ $i }} bintang"
                                    >
                                        <svg
                                            class="h-7 w-7 transition-colors {{ $isActiveStar ? 'text-amber-400 fill-amber-400' : 'text-slate-300 fill-slate-200 group-hover:text-amber-300' }}"
                                            viewBox="0 0 20 20"
                                            aria-hidden="true"
                                        >
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                        </svg>
                                    </button>
                                @endfor
                            </div>

                            <div class="inline-flex items-center gap-2 rounded-full bg-[#FAF6F0] border border-[#E6DFD3] px-3 py-1 text-xs">
                                <span class="font-semibold text-[#1A362D] tabular-nums">
                                    {{ $rating }} / 5
                                </span>
                                <span class="text-[#5C6660]">
                                    &middot; {{ $ratingLabels[$rating] ?? 'Segar' }}
                                </span>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('rating')" class="mt-1" />
                    </div>

                    <!-- Optional Comment Textarea -->
                    <div class="space-y-1.5">
                        <label for="review-comment" class="block text-xs font-medium text-[#1A362D]">
                            Komentar Ulasan <span class="font-normal text-[#5C6660]">(opsional, maks. 500 karakter)</span>
                        </label>
                        <textarea
                            id="review-comment"
                            rows="4"
                            maxlength="500"
                            wire:model="comment"
                            placeholder="Ceritakan pengalaman Anda mengenai rasa, manis, dan kesegaran buah ini..."
                            class="block w-full rounded-md border-[#E6DFD3] bg-[#FAF6F0] text-sm text-[#1A362D] placeholder-[#5C6660] focus:border-[#1A362D] focus:ring-[#1A362D]"
                        ></textarea>
                        <x-input-error :messages="$errors->get('comment')" class="mt-1" />
                        <x-input-error :messages="$errors->get('review')" class="mt-1" />
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E6DFD3]">
                        <button
                            type="button"
                            wire:click="closeReviewModal"
                            class="rounded-full border border-[#E6DFD3] bg-white px-5 py-2.5 text-xs font-medium text-[#1A362D] hover:border-[#1A362D] transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="submitReview"
                            class="inline-flex items-center gap-2 rounded-full bg-[#1A362D] px-5 py-2.5 text-xs font-medium text-[#FAF6F0] hover:bg-[#132922] disabled:opacity-60 disabled:cursor-not-allowed transition"
                        >
                            <span wire:loading.remove wire:target="submitReview">Kirim Ulasan</span>
                            <span wire:loading.inline-flex wire:target="submitReview" class="items-center gap-2">
                                <svg class="h-3.5 w-3.5 animate-spin text-[#FAF6F0]" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                <span>Mengirim...</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
