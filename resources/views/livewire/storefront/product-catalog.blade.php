<div class="pb-16">
    @php
        $topSlides = $monthlyTopProducts ?? [];
    @endphp

    @include('livewire.storefront.partials.catalog-hero')

    <!-- Main Catalog Container -->
    <div id="etalase-katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 scroll-mt-[128px] sm:scroll-mt-[84px]">
        <!-- Editorial Quick Filter & Sort Bar (Search Input lives in Navbar) -->
        <div class="rounded-xl bg-white border border-[#E6DFD3] p-4 sm:px-5 sm:py-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5">
            <!-- Category Strip -->
            <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto pb-0.5 lg:pb-0 scrollbar-none text-xs -mx-4 px-4 sm:mx-0 sm:px-0">
                <span class="text-[#5C6660] font-medium whitespace-nowrap mr-1">
                    Pencarian Cepat:
                </span>

                <button
                    type="button"
                    wire:click="selectCategory('')"
                    class="inline-flex min-h-[36px] items-center rounded-full px-3.5 py-2 font-medium transition whitespace-nowrap border {{ $search === '' ? 'border-[#1A362D] bg-[#1A362D] text-[#FAF8F5]' : 'border-[#E6E1D6] bg-[#FAF8F5] text-[#5C6660] hover:border-[#1A362D] hover:text-[#1A362D]' }}"
                >
                    Semua
                </button>

                @foreach (['Apel', 'Mangga', 'Jeruk', 'Stroberi', 'Alpukat', 'Pisang', 'Melon', 'Semangka', 'Anggur'] as $fruitName)
                    <button
                        type="button"
                        wire:click="selectCategory('{{ $fruitName }}')"
                        class="inline-flex min-h-[36px] items-center rounded-full px-3.5 py-2 font-medium transition whitespace-nowrap border {{ strcasecmp($search, $fruitName) === 0 ? 'border-[#1A362D] bg-[#1A362D] text-[#FAF8F5]' : 'border-[#E6E1D6] bg-[#FAF8F5] text-[#5C6660] hover:border-[#1A362D] hover:text-[#1A362D]' }}"
                    >
                        {{ $fruitName }}
                    </button>
                @endforeach
            </div>

            <!-- Controls Right -->
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 sm:gap-2.5 w-full lg:w-auto shrink-0 pt-3 border-t border-[#E6E1D6] lg:pt-0 lg:border-t-0">
                <!-- Sort Dropdown -->
                <div class="flex items-center justify-between gap-1 bg-[#FAF8F5] border border-[#E6E1D6] rounded-lg px-3 py-0.5 min-w-0 focus-within:ring-1 focus-within:ring-[#1A362D] focus-within:border-[#1A362D]">
                    <label for="catalog-sort" class="text-[11px] sm:text-xs font-medium text-[#5C6660] whitespace-nowrap">
                        Urutkan:
                    </label>
                    <select
                        id="catalog-sort"
                        wire:model.live="sortBy"
                        class="w-full bg-transparent border-0 py-2 pl-1 pr-6 text-xs sm:text-sm font-medium text-[#1A362D] focus:ring-0 focus:outline-none"
                    >
                        @foreach (\App\Livewire\Storefront\ProductCatalog::SORT_OPTIONS as $sortValue => $sortLabel)
                            <option value="{{ $sortValue }}">{{ $sortLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Available Stock Toggle -->
                <label
                    for="catalog-only-available"
                    class="inline-flex items-center justify-center gap-2 cursor-pointer select-none rounded-lg border px-3.5 py-2.5 text-xs sm:text-sm font-medium transition {{ $onlyAvailable ? 'border-[#1A362D] bg-[#1A362D] text-[#FAF8F5]' : 'border-[#E6E1D6] bg-[#FAF8F5] text-[#1A362D] hover:border-[#1A362D]' }}"
                >
                    <input
                        id="catalog-only-available"
                        type="checkbox"
                        wire:model.live="onlyAvailable"
                        class="h-3.5 w-3.5 rounded border-[#E6E1D6] text-[#1A362D] focus:ring-[#1A362D] shrink-0"
                    >
                    <span class="truncate">Stok Tersedia</span>
                </label>

                <!-- Reset Filter Button -->
                @if ($hasActiveFilters)
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="col-span-2 sm:col-span-1 inline-flex items-center justify-center gap-1.5 rounded-lg border border-[#E6E1D6] bg-white px-3.5 py-2.5 text-xs font-medium text-[#C0451B] hover:border-[#C0451B] transition"
                    >
                        <span>Reset Filter</span>
                    </button>
                @endif
            </div>
        </div>

        <!-- Floating 5s Feedback Notification -->
        <x-floating-notice
            :message="$feedbackMessage"
            :type="$feedbackType === 'success' ? 'success' : 'warning'"
            dismiss="dismissFeedback"
        />

        <!-- Real-Time Product Grid Area -->
        <div id="hasil-etalase-buah" wire:poll.30s.visible class="space-y-6 min-h-[420px] scroll-mt-[128px] sm:scroll-mt-[84px]">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pt-2">
                <div>
                    <h2 class="font-display text-3xl sm:text-4xl font-normal text-[#1A362D] tracking-tight flex flex-wrap items-center gap-2.5">
                        <span>Etalase Buah</span>
                        @if ($search !== '')
                            <span class="font-sans text-xs font-medium text-[#1A362D] bg-white border border-[#E6E1D6] px-3 py-1 rounded-full">
                                "{{ $search }}"
                            </span>
                        @endif
                    </h2>
                    <p class="mt-1 text-xs sm:text-sm text-[#5C6660]">
                        Menampilkan <strong class="font-semibold text-[#1A362D] tabular-nums">{{ $products->total() }}</strong> pilihan buah siap kirim
                    </p>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white border border-[#E6E1D6] px-3 py-1 text-xs font-medium text-[#5C6660]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#1A362D]"></span>
                        <span>Stok diperbarui langsung</span>
                    </span>

                    <span wire:loading.inline-flex wire:target="search, sortBy, onlyAvailable, selectCategory" class="items-center gap-1.5 rounded-full bg-[#1A362D] px-3 py-1 text-xs font-medium text-[#FAF8F5]">
                        <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span>Menyaring...</span>
                    </span>
                </div>
            </div>

            @if ($products->isEmpty())
                <!-- Quiet Editorial Empty State -->
                <div class="rounded-xl bg-white border border-[#E6E1D6] px-6 py-20 text-center">
                    <h3 class="font-display text-2xl sm:text-3xl font-normal text-[#1A362D]">Buah yang dicari belum tersedia</h3>
                    <p class="mt-2 text-sm text-[#5C6660] max-w-md mx-auto">
                        Coba gunakan kata kunci pencarian lain atau atur ulang filter ketersediaan stok.
                    </p>
                    @if ($hasActiveFilters)
                        <div class="mt-6">
                            <button
                                type="button"
                                wire:click="resetFilters"
                                class="inline-flex items-center gap-2 rounded-full bg-[#1A362D] px-6 py-2.5 text-sm font-medium text-[#FAF8F5] hover:bg-[#132922] transition"
                            >
                                <span>Reset Filter</span>
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <!-- Editorial Organic Product Grid -->
                <div class="flex flex-col justify-between min-h-[460px] gap-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5 lg:gap-6">
                    @foreach ($products as $product)
                        @php
                            $isSoldOut = $product->isOutOfStock();
                            $avgRating = $product->reviews_count > 0 ? round((float) $product->reviews_avg_rating, 1) : null;
                            $isWishlisted = in_array((int) $product->id, $wishlistedProductIds ?? [], true);
                        @endphp

                        <article
                            wire:key="catalog-card-{{ $product->id }}"
                            class="group flex flex-col overflow-hidden rounded-xl bg-white border border-[#E6DFD3] hover:border-[#1A362D]/40 transition-colors duration-200"
                        >
                            <!-- Balanced Aspect 4:3 Photo Frame -->
                            <div class="relative aspect-[4/3] w-full overflow-hidden bg-[#FAF8F5]">
                                <a
                                    href="{{ route('products.show', $product->slug) }}"
                                    wire:navigate.hover
                                    aria-label="Lihat foto {{ $product->name }}"
                                    class="block h-full w-full"
                                >
                                    <div data-fruit-image-frame class="h-full w-full">
                                        @if ($product->imageUrl)
                                            <picture class="block h-full w-full">
                                                @if ($product->webpUrl)
                                                    <source srcset="{{ $product->webpUrl }}" type="image/webp">
                                                @endif
                                                <img
                                                    onerror="const f = this.closest('[data-fruit-image-frame]'); if (f) { const fb = f.querySelector('[data-fruit-fallback]'); if (fb) fb.classList.remove('hidden'); } const pic = this.closest('picture'); (pic || this).classList.add('hidden');"
                                                    src="{{ $product->imageUrl }}"
                                                    alt="{{ $product->name }}"
                                                    width="640"
                                                    height="480"
                                                    @if ($loop->first)
                                                        fetchpriority="high"
                                                        loading="eager"
                                                    @elseif ($loop->index < 4)
                                                        loading="eager"
                                                    @else
                                                        loading="lazy"
                                                        decoding="async"
                                                    @endif
                                                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105 {{ $isSoldOut ? 'opacity-50 grayscale' : '' }}"
                                                >
                                            </picture>
                                        @endif

                                        <div
                                            data-fruit-fallback
                                            class="{{ $product->imageUrl ? 'hidden ' : '' }}flex h-full w-full flex-col items-center justify-center bg-[#FAF8F5] p-4 text-center {{ $isSoldOut ? 'opacity-60' : '' }}"
                                        >
                                            <x-application-logo class="h-9 w-9 opacity-80" />
                                            <span class="mt-2 text-xs font-medium text-[#5C6660]">Fruitopia</span>
                                        </div>
                                    </div>
                                </a>

                                <!-- Subtle Stock Badge (Only when Habis or Low Stock) -->
                                @if ($isSoldOut)
                                    <div class="pointer-events-none absolute top-3 left-3">
                                        <span class="inline-flex items-center rounded-md bg-[#C0451B] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-white">
                                            Habis
                                        </span>
                                    </div>
                                @elseif ($product->isLowStock())
                                    <div class="pointer-events-none absolute top-3 left-3">
                                        <span class="inline-flex items-center rounded-md bg-[#FAF8F5]/95 border border-[#E6E1D6] px-2.5 py-1 text-[10px] font-semibold text-[#C0451B] tabular-nums">
                                            Sisa {{ $product->stock }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Minimal Wishlist Button (Top-Right) -->
                                <button
                                    type="button"
                                    wire:click="toggleWishlist({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="toggleWishlist({{ $product->id }})"
                                    class="absolute top-3 right-3 z-10 inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#FAF8F5]/90 border border-[#E6E1D6] transition hover:border-[#1A362D] active:scale-95 {{ $isWishlisted ? 'text-[#C0451B]' : 'text-[#1A362D]' }}"
                                    title="{{ $isWishlisted ? 'Hapus dari favorit' : 'Simpan ke favorit' }}"
                                    aria-label="{{ $isWishlisted ? 'Hapus '.$product->name.' dari favorit' : 'Simpan '.$product->name.' ke favorit' }}"
                                >
                                    @if ($isWishlisted)
                                        <svg class="h-4 w-4 fill-[#C0451B] text-[#C0451B]" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" />
                                        </svg>
                                    @else
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                        </svg>
                                    @endif
                                </button>
                            </div>

                            <!-- Clean Airy Card Body -->
                            <div class="flex flex-1 flex-col p-4 sm:p-5">
                                <div class="space-y-1.5 mb-4">
                                    <h3 class="font-display text-xl sm:text-[1.35rem] font-normal tracking-tight text-[#1A362D] leading-snug line-clamp-1">
                                        <a
                                            href="{{ route('products.show', $product->slug) }}"
                                            wire:navigate.hover
                                            class="inline-flex min-h-[36px] items-center hover:text-[#C0451B] transition-colors"
                                        >
                                            {{ $product->name }}
                                        </a>
                                    </h3>

                                    @php
                                        $hasReviews = (int) $product->reviews_count > 0;
                                        $displayRating = $hasReviews ? number_format((float) $avgRating, 1) : '0.0';
                                    @endphp

                                    <div class="flex items-center justify-between gap-2 text-xs text-[#5C6660]">
                                        <span class="tabular-nums {{ $isSoldOut ? 'text-[#C0451B] font-medium' : '' }}">
                                            {{ $isSoldOut ? 'Stok habis' : 'Tersedia '.$product->stock.' '.$product->unitLabel() }}
                                        </span>

                                        <span class="inline-flex items-center gap-1 tabular-nums text-[#5C6660]">
                                            <svg class="h-3.5 w-3.5 {{ $hasReviews ? 'fill-[#C0451B] text-[#C0451B]' : 'fill-[#B8B1A3] text-[#B8B1A3]' }}" viewBox="0 0 20 20" aria-hidden="true">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                            </svg>
                                            <span>{{ $displayRating }}</span>
                                            <span>({{ (int) $product->reviews_count }})</span>
                                        </span>
                                    </div>

                                    <div>
                                        <a
                                            href="{{ route('products.show', $product->slug) }}"
                                            wire:navigate.hover
                                            class="inline-flex min-h-[36px] items-center text-[11px] font-medium text-[#5C6660] hover:text-[#1A362D] underline-offset-4 hover:underline transition"
                                        >
                                            Lihat Detail<span class="sr-only"> {{ $product->name }}</span>
                                        </a>
                                    </div>
                                </div>

                                <!-- Price + Single Primary Action -->
                                <div class="mt-auto pt-4 border-t border-[#E6E1D6] flex items-center justify-between gap-3">
                                    <p class="text-base font-semibold text-[#1A362D] tabular-nums whitespace-nowrap">
                                        {{ $product->formattedPrice }}
                                        <span class="text-xs font-normal text-[#5C6660]">/ {{ $product->unitLabel() }}</span>
                                    </p>

                                    <button
                                        type="button"
                                        wire:click="addToCart({{ $product->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="addToCart({{ $product->id }})"
                                        @disabled($isSoldOut)
                                        class="inline-flex min-h-[36px] items-center justify-center rounded-full px-4 py-2 text-xs font-semibold transition {{ $isSoldOut ? 'cursor-not-allowed bg-[#FAF7F2] text-[#55635C]/60 border border-[#E6DFD5]' : 'bg-[#C0451B] text-white hover:bg-[#A63914] active:scale-[0.98]' }}"
                                    >
                                        @if ($isSoldOut)
                                            <span>Habis</span>
                                        @else
                                            <span wire:loading.remove wire:target="addToCart({{ $product->id }})">+ Tambah</span>
                                            <span wire:loading wire:target="addToCart({{ $product->id }})">Memproses...</span>
                                        @endif
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if ($products->hasPages())
                    <div class="pt-4 border-t border-[#E6DFD3]">
                        {{ $products->links(data: ['scrollTo' => '#hasil-etalase-buah']) }}
                    </div>
                @endif
                </div>
            @endif
        </div>
    </div>
</div>
