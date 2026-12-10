        <!-- Buyer Reviews Section -->
        <section class="space-y-6" aria-labelledby="reviews-heading">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-[#E6E1D6] pb-4">
                <div>
                    <h2 id="reviews-heading" class="font-display text-3xl sm:text-4xl font-normal text-[#1A362D] tracking-tight">
                        Ulasan Pembeli <span class="tabular-nums text-[#5C6660]">({{ $product->reviews_count }})</span>
                    </h2>
                    <p class="mt-1 text-sm md:text-base text-[#5C6660]">
                        Catatan jujur dari pelanggan yang telah menerima buah ini.
                    </p>
                </div>

                @if ($avgRating !== null)
                    <div class="inline-flex items-center gap-3 rounded-lg bg-white border border-[#E6E1D6] px-4 py-2">
                        <span class="font-display text-2xl text-[#1A362D] tabular-nums">{{ number_format($avgRating, 1) }}</span>
                        <div class="flex flex-col">
                            <div class="flex items-center gap-0.5">
                                @for ($star = 1; $star <= 5; $star++)
                                    <svg
                                        class="h-3.5 w-3.5 {{ $star <= round($avgRating) ? 'fill-[#C0451B] text-[#C0451B]' : 'fill-[#E6E1D6] text-[#E6E1D6]' }}"
                                        viewBox="0 0 20 20"
                                        aria-hidden="true"
                                    >
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-[11px] text-[#5C6660] tabular-nums">Dari {{ $product->reviews_count }} pembeli</span>
                        </div>
                    </div>
                @endif
            </div>

            @if ($reviews->isEmpty())
                <div class="rounded-xl bg-white border border-[#E6E1D6] p-10 text-center">
                    <h3 class="font-display text-2xl font-normal text-[#1A362D]">Belum ada ulasan</h3>
                    <p class="mt-1.5 text-sm md:text-base text-[#5C6660] max-w-md mx-auto">
                        Ulasan dapat dikirimkan setelah pesanan {{ $product->name }} selesai diterima.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($reviews as $review)
                        <article
                            wire:key="product-review-{{ $review->id }}"
                            class="rounded-xl bg-white border border-[#E6E1D6] p-5 sm:p-6 space-y-3"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1A362D] text-xs font-semibold text-[#FAF8F5] uppercase">
                                        {{ mb_substr($review->user?->name ?? 'P', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#1A362D]">
                                            {{ $review->user?->name ?? 'Pembeli Fruitopia' }}
                                        </p>
                                        <div class="flex items-center gap-2 text-xs text-[#5C6660]">
                                            <span class="inline-flex items-center gap-1 text-[11px] font-medium text-[#1A362D]">
                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                </svg>
                                                Terverifikasi
                                            </span>
                                            <span aria-hidden="true">&middot;</span>
                                            <time datetime="{{ $review->created_at?->toIso8601String() }}" class="tabular-nums">
                                                {{ $review->created_at?->format('d M Y') }}
                                            </time>
                                        </div>
                                    </div>
                                </div>

                                <!-- 1-5 Star Rating -->
                                <div class="flex items-center gap-0.5" aria-label="Rating {{ $review->rating }} dari 5 bintang">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <svg
                                            class="h-3.5 w-3.5 {{ $star <= $review->rating ? 'fill-[#C0451B] text-[#C0451B]' : 'fill-[#E6E1D6] text-[#E6E1D6]' }}"
                                            viewBox="0 0 20 20"
                                            aria-hidden="true"
                                        >
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                        </svg>
                                    @endfor
                                </div>
                            </div>

                            @if (filled($review->comment))
                                <p class="text-sm text-[#5C6660] leading-relaxed pt-1">
                                    {{ $review->comment }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>

                @if ($product->reviews_count > 4)
                    <div class="flex justify-center pt-1">
                        <button
                            type="button"
                            wire:click="openReviewsModal"
                            class="inline-flex min-h-[42px] items-center gap-2 rounded-full border border-[#1A362D]/25 bg-white px-6 py-2.5 text-sm font-medium text-[#1A362D] hover:border-[#1A362D] hover:bg-[#FAF8F5] transition"
                        >
                            <span>Lihat Semua Ulasan ({{ $product->reviews_count }})</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                @endif
            @endif
        </section>

        @if ($showReviewsModal)
            <div
                class="fixed inset-0 z-50 overflow-y-auto"
                role="dialog"
                aria-modal="true"
                aria-labelledby="all-reviews-modal-title"
                x-data
                x-on:keydown.escape.window="$wire.closeReviewsModal()"
            >
                <div class="fixed inset-0 bg-[#1A362D]/45 backdrop-blur-xs" wire:click="closeReviewsModal"></div>

                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-2xl overflow-hidden rounded-2xl border border-[#E6E1D6] bg-[#FAF8F5] shadow-xl">
                        <!-- Modal Header -->
                        <div class="flex items-start justify-between gap-4 border-b border-[#E6E1D6] bg-white px-6 py-5">
                            <div>
                                <h3 id="all-reviews-modal-title" class="font-display text-2xl sm:text-3xl font-normal text-[#1A362D]">
                                    Semua Ulasan &mdash; {{ $product->name }}
                                </h3>
                                <div class="mt-1.5 flex items-center gap-2 text-xs sm:text-sm text-[#5C6660]">
                                    <span class="font-semibold text-[#1A362D] tabular-nums">{{ number_format((float) ($avgRating ?? 0), 1) }} / 5.0</span>
                                    <span aria-hidden="true">&middot;</span>
                                    <span class="tabular-nums">{{ $product->reviews_count }} ulasan terverifikasi</span>
                                </div>
                            </div>

                            <button
                                type="button"
                                wire:click="closeReviewsModal"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#E6E1D6] bg-[#FAF8F5] text-[#5C6660] hover:border-[#1A362D] hover:text-[#1A362D] transition"
                                aria-label="Tutup semua ulasan"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Star Rating Filter Strip -->
                        <div class="flex flex-wrap items-center gap-2 border-b border-[#E6E1D6] bg-white px-6 py-3">
                            <button
                                type="button"
                                wire:click="filterReviews(null)"
                                class="inline-flex min-h-[36px] items-center rounded-full border px-3.5 py-1.5 text-xs font-medium transition {{ $reviewRatingFilter === null ? 'border-[#1A362D] bg-[#1A362D] text-[#FAF8F5]' : 'border-[#E6E1D6] bg-[#FAF8F5] text-[#5C6660] hover:border-[#1A362D] hover:text-[#1A362D]' }}"
                            >
                                Semua ({{ $product->reviews_count }})
                            </button>

                            @for ($starFilter = 5; $starFilter >= 1; $starFilter--)
                                @php
                                    $starCount = (int) ($ratingCounts[$starFilter] ?? 0);
                                @endphp
                                <button
                                    type="button"
                                    wire:click="filterReviews({{ $starFilter }})"
                                    class="inline-flex min-h-[36px] items-center gap-1 rounded-full border px-3 py-1.5 text-xs font-medium tabular-nums transition {{ $reviewRatingFilter === $starFilter ? 'border-[#1A362D] bg-[#1A362D] text-[#FAF8F5]' : 'border-[#E6E1D6] bg-[#FAF8F5] text-[#5C6660] hover:border-[#1A362D] hover:text-[#1A362D]' }}"
                                >
                                    <span>{{ $starFilter }}</span>
                                    <svg class="h-3 w-3 {{ $reviewRatingFilter === $starFilter ? 'fill-[#FAF8F5] text-[#FAF8F5]' : 'fill-[#C0451B] text-[#C0451B]' }}" viewBox="0 0 20 20" aria-hidden="true">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                    </svg>
                                    <span>({{ $starCount }})</span>
                                </button>
                            @endfor
                        </div>

                        <!-- Scrollable Review Cards -->
                        <div class="max-h-[60vh] overflow-y-auto overscroll-contain p-6 space-y-4">
                            @forelse ($modalReviews as $modalReview)
                                <article
                                    wire:key="modal-review-{{ $modalReview->id }}"
                                    class="rounded-xl bg-white border border-[#E6E1D6] p-5 space-y-2.5"
                                >
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#1A362D] text-xs font-semibold text-[#FAF8F5] uppercase">
                                                {{ mb_substr($modalReview->user?->name ?? 'P', 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-[#1A362D]">
                                                    {{ $modalReview->user?->name ?? 'Pembeli Fruitopia' }}
                                                </p>
                                                <time datetime="{{ $modalReview->created_at?->toIso8601String() }}" class="text-xs text-[#5C6660] tabular-nums">
                                                    {{ $modalReview->created_at?->format('d M Y') }}
                                                </time>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-0.5" aria-label="Rating {{ $modalReview->rating }} dari 5 bintang">
                                            @for ($star = 1; $star <= 5; $star++)
                                                <svg
                                                    class="h-3.5 w-3.5 {{ $star <= $modalReview->rating ? 'fill-[#C0451B] text-[#C0451B]' : 'fill-[#E6E1D6] text-[#E6E1D6]' }}"
                                                    viewBox="0 0 20 20"
                                                    aria-hidden="true"
                                                >
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>

                                    @if (filled($modalReview->comment))
                                        <p class="text-sm text-[#5C6660] leading-relaxed">
                                            {{ $modalReview->comment }}
                                        </p>
                                    @endif
                                </article>
                            @empty
                                <div class="rounded-xl bg-white border border-[#E6E1D6] p-8 text-center">
                                    <p class="text-sm text-[#5C6660]">
                                        Belum ada ulasan dengan rating {{ $reviewRatingFilter }} bintang.
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Related Fruits Recommendation -->
        @if ($relatedProducts->isNotEmpty())
            <section class="space-y-6 pt-6 border-t border-[#E6E1D6]" aria-labelledby="related-fruits-heading">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <h2 id="related-fruits-heading" class="font-display text-3xl sm:text-4xl font-normal text-[#1A362D] tracking-tight">
                            Pilihan Buah Segar Lainnya
                        </h2>
                        <p class="mt-1 text-sm md:text-base text-[#5C6660]">
                            Buah pilihan lain yang tersedia hari ini.
                        </p>
                    </div>

                    <a
                        href="{{ route('home') }}"
                        wire:navigate.hover
                        class="text-sm md:text-base font-medium text-[#1A362D] hover:text-[#C0451B] inline-flex items-center gap-1 transition"
                    >
                        <span>Lihat Semua</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach ($relatedProducts as $related)
                        <a
                            wire:key="related-product-{{ $related->id }}"
                            href="{{ route('products.show', $related->slug) }}"
                            wire:navigate.hover
                            class="group flex flex-col overflow-hidden rounded-xl bg-white border border-[#E6E1D6] hover:border-[#1A362D]/40 transition-colors"
                        >
                            <div class="aspect-[4/3] w-full overflow-hidden bg-[#FAF8F5]">
                                @if ($related->imageUrl)
                                    <picture class="block h-full w-full">
                                        @if ($related->webpUrl)
                                            <source srcset="{{ $related->webpUrl }}" type="image/webp">
                                        @endif
                                        <img
                                            src="{{ $related->imageUrl }}"
                                            alt="{{ $related->name }}"
                                            width="640"
                                            height="480"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out {{ $related->isOutOfStock() ? 'opacity-50 grayscale' : '' }}"
                                        >
                                    </picture>
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-[#FAF8F5]">
                                        <x-application-logo class="h-9 w-9 opacity-80" />
                                    </div>
                                @endif
                            </div>

                            <div class="p-4 flex flex-1 flex-col justify-between space-y-2.5">
                                <div class="space-y-1">
                                    <h3 class="font-display text-lg sm:text-xl font-normal text-[#1A362D] group-hover:text-[#C0451B] transition-colors line-clamp-1">
                                        {{ $related->name }}
                                    </h3>

                                    @php
                                        $relatedHasReviews = (int) $related->reviews_count > 0;
                                        $relatedRating = $relatedHasReviews ? number_format((float) $related->reviews_avg_rating, 1) : '0.0';
                                    @endphp
                                    <div class="inline-flex items-center gap-1 text-xs md:text-sm text-[#5C6660] tabular-nums">
                                        <svg class="h-3.5 w-3.5 {{ $relatedHasReviews ? 'fill-[#C0451B] text-[#C0451B]' : 'fill-[#B8B1A3] text-[#B8B1A3]' }}" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                        </svg>
                                        <span>{{ $relatedRating }}</span>
                                        <span>({{ (int) $related->reviews_count }})</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-2 border-t border-[#E6E1D6]">
                                    <span class="text-sm md:text-base font-semibold text-[#1A362D] tabular-nums">
                                        {{ $related->formattedPrice }}
                                    </span>

                                    @if ($related->isOutOfStock())
                                        <span class="text-xs md:text-sm font-medium text-[#C0451B]">Habis</span>
                                    @else
                                        <span class="text-xs md:text-sm text-[#5C6660]">Tersedia</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
