<div @if (! $showReviewsModal) wire:poll.30s.visible @endif class="py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12 sm:space-y-16">
        <!-- Minimal Breadcrumbs -->
        <nav class="flex flex-wrap items-center justify-between gap-3 text-sm md:text-base" aria-label="Breadcrumb">
            <div class="flex items-center gap-2 text-[#5C6660] min-w-0">
                <a
                    href="{{ route('home') }}"
                    wire:navigate.hover
                    class="inline-flex items-center gap-1.5 font-medium text-[#5C6660] hover:text-[#1A362D] transition"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span>Katalog Buah</span>
                </a>

                <svg class="h-3.5 w-3.5 text-[#E6E1D6] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>

                <span class="font-medium text-[#1A362D] truncate">{{ $product->name }}</span>
            </div>

            <a
                href="{{ route('home') }}"
                wire:navigate.hover
                class="hidden sm:inline-flex items-center gap-1.5 text-xs md:text-sm font-medium text-[#5C6660] hover:text-[#1A362D] border border-[#E6E1D6] bg-white hover:border-[#1A362D] px-4 py-1.5 rounded-full transition"
            >
                <span>Lihat Buah Lainnya</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </nav>

        <!-- Main Product Surface -->
        <div class="rounded-xl bg-white border border-[#E6E1D6] p-5 sm:p-7 lg:p-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 lg:gap-12 items-start">
                @php
                    $isSoldOut = $product->isOutOfStock();
                    $avgRating = $product->reviews_count > 0 ? round((float) $product->reviews_avg_rating, 1) : null;
                    $currentQty = max(1, (int) $quantity);
                    $subtotalPrice = $currentQty * (int) $product->price;
                @endphp

                <!-- Left Column: Balanced Product Image & Quiet Service Row -->
                <div class="md:col-span-5 space-y-4 md:space-y-5">
                    <div class="relative group rounded-xl overflow-hidden bg-[#FAF8F5] border border-[#E6E1D6]">
                        <div data-fruit-image-frame class="aspect-[4/3] sm:aspect-square max-h-[380px] md:max-h-[420px] lg:max-h-[460px] w-full flex items-center justify-center overflow-hidden">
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
                                        fetchpriority="high"
                                        loading="eager"
                                        decoding="async"
                                        class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out {{ $isSoldOut ? 'opacity-55 grayscale' : '' }}"
                                    >
                                </picture>
                            @endif

                            <div
                                data-fruit-fallback
                                class="{{ $product->imageUrl ? 'hidden ' : '' }}flex h-full w-full flex-col items-center justify-center p-8 text-center"
                            >
                                <x-application-logo class="h-12 w-12 opacity-80" />
                                <p class="mt-3 font-display text-xl text-[#1A362D]">{{ $product->name }}</p>
                                <p class="text-xs text-[#5C6660] mt-1">Fruitopia</p>
                            </div>
                        </div>

                        <!-- Minimal Stock Tag (Only when Habis or Low Stock) -->
                        @if ($isSoldOut)
                            <div class="pointer-events-none absolute top-3 left-3 z-10">
                                <span class="inline-flex items-center rounded-md bg-[#C0451B] px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white">
                                    Habis
                                </span>
                            </div>
                        @elseif ($product->isLowStock())
                            <div class="pointer-events-none absolute top-3 left-3 z-10">
                                <span class="inline-flex items-center rounded-md bg-[#FAF8F5]/95 border border-[#E6E1D6] px-3 py-1 text-[11px] font-semibold text-[#C0451B] tabular-nums">
                                    Sisa {{ $product->stock }}
                                </span>
                            </div>
                        @endif

                        <!-- Top-Right Minimal Wishlist Button -->
                        <button
                            type="button"
                            wire:click="toggleWishlist"
                            wire:loading.attr="disabled"
                            class="absolute top-3 right-3 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#E6E1D6] bg-[#FAF8F5]/95 transition hover:border-[#1A362D] active:scale-95 focus:outline-none focus:ring-2 focus:ring-[#1A362D] {{ $isWishlisted ? 'text-[#C0451B]' : 'text-[#1A362D]' }}"
                            title="{{ $isWishlisted ? 'Hapus dari favorit' : 'Simpan ke favorit' }}"
                            aria-label="{{ $isWishlisted ? 'Hapus '.$product->name.' dari favorit' : 'Simpan '.$product->name.' ke favorit' }}"
                        >
                            @if ($isWishlisted)
                                <svg class="h-5 w-5 fill-[#C0451B] text-[#C0451B]" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" />
                                </svg>
                            @else
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                </svg>
                            @endif
                        </button>
                    </div>

                    <!-- Quiet Hairline Service Notes -->
                    <div class="grid grid-cols-3 divide-x divide-[#D2DFD6] rounded-lg border border-[#D2DFD6] bg-[#E6EFE9] py-3 text-center">
                        <div class="px-2">
                            <p class="text-xs md:text-sm font-semibold text-[#1A362D]">Sortir Harian</p>
                            <p class="mt-0.5 text-[11px] md:text-xs text-[#5C6660]">Panen pagi</p>
                        </div>
                        <div class="px-2">
                            <p class="text-xs md:text-sm font-semibold text-[#1A362D]">Kirim Cepat</p>
                            <p class="mt-0.5 text-[11px] md:text-xs text-[#5C6660]">Hari yang sama</p>
                        </div>
                        <div class="px-2">
                            <p class="text-xs md:text-sm font-semibold text-[#1A362D]">Bayar COD</p>
                            <p class="mt-0.5 text-[11px] md:text-xs text-[#5C6660]">Saat tiba</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Product Information & Purchase Controls -->
                <div class="md:col-span-7 space-y-5 md:space-y-6 flex flex-col justify-between">
                    <div class="space-y-5">
                        <!-- Stock & Rating Metadata -->
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            @if ($isSoldOut)
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#C0451B]/40 bg-[#C0451B]/10 px-3 py-1 text-xs md:text-sm font-semibold text-[#C0451B]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#C0451B]"></span>
                                    Habis
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E6E1D6] bg-[#FAF8F5] px-3 py-1 text-xs md:text-sm font-medium text-[#1A362D] tabular-nums">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#1A362D]"></span>
                                    Tersedia: {{ $product->stock }} {{ $product->unitLabel() }}
                                </span>
                            @endif

                            @if ($avgRating !== null)
                                <div class="inline-flex items-center gap-2 text-xs md:text-sm text-[#5C6660] tabular-nums">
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
                                    <span class="font-semibold text-[#1A362D]">{{ number_format($avgRating, 1) }} / 5.0</span>
                                    <span>({{ $product->reviews_count }} ulasan)</span>
                                </div>
                            @else
                                <span class="text-xs md:text-sm text-[#5C6660]">Belum ada ulasan</span>
                            @endif
                        </div>

                        <!-- Title & Price -->
                        <div class="space-y-2 pb-5 border-b border-[#E6E1D6]">
                            <h1 class="font-display text-4xl md:text-[2.75rem] lg:text-5xl font-normal text-[#1A362D] tracking-tight leading-[1.12]">
                                {{ $product->name }}
                            </h1>

                            <div class="flex items-baseline gap-2 pt-1">
                                <p class="text-2xl md:text-3xl lg:text-[2rem] font-semibold text-[#1A362D] tracking-tight tabular-nums">
                                    {{ $product->formattedPrice }}
                                </p>
                                <span class="text-sm md:text-base text-[#5C6660]">
                                    / {{ $product->unitLabel() }}
                                </span>
                            </div>
                        </div>

                        <!-- Editorial Description -->
                        <div class="space-y-2">
                            <h2 class="text-xs md:text-sm font-semibold uppercase tracking-[0.14em] text-[#5C6660]">
                                Deskripsi Buah
                            </h2>
                            <p class="text-sm sm:text-base md:text-[17px] text-[#5C6660] leading-relaxed whitespace-pre-line">
                                {{ $product->description }}
                            </p>
                        </div>
                    </div>

                    <!-- Purchase Actions & Controls -->
                    <div class="pt-6 border-t border-[#E6E1D6] space-y-4">
                        @if ($existingCartQuantity > 0)
                            <div class="flex items-center gap-2.5 rounded-lg bg-[#E6EFE9] border border-[#D2DFD6] px-4 py-2.5 text-xs sm:text-sm md:text-[15px] text-[#1A362D]">
                                <svg class="h-4 w-4 shrink-0 text-[#1A362D]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <span>Sudah ada <strong class="font-semibold tabular-nums">{{ $existingCartQuantity }}</strong> {{ $product->unitLabel() }} produk ini di keranjang Anda.</span>
                            </div>
                        @endif

                        <!-- Floating 5s Feedback Notification -->
                        <x-floating-notice
                            :message="$feedbackMessage"
                            :type="$feedbackType === 'success' ? 'success' : 'warning'"
                            dismiss="dismissFeedback"
                        />

                        @if ($isSoldOut)
                            <!-- Sold Out Disabled Button -->
                            <div class="space-y-2">
                                <button
                                    type="button"
                                    disabled
                                    class="flex w-full items-center justify-center gap-2 rounded-full border border-[#E6E1D6] bg-[#FAF8F5] px-6 py-3.5 text-sm md:text-base font-medium text-[#5C6660] cursor-not-allowed"
                                >
                                    <span>Stok Habis</span>
                                </button>
                                <p class="text-xs md:text-sm text-center text-[#5C6660]">
                                    Stok sedang kosong. Cek kembali besok saat panen baru tiba.
                                </p>
                            </div>
                        @else
                            <!-- Subtotal Live Preview -->
                            <div class="flex items-center justify-between text-sm md:text-base text-[#5C6660]">
                                <span>Subtotal Belanja</span>
                                <span class="font-semibold text-[#1A362D] tabular-nums">
                                    Rp {{ number_format($subtotalPrice, 0, ',', '.') }}
                                    <span class="text-xs md:text-sm font-normal text-[#5C6660]">({{ $currentQty }} {{ $product->unitLabel() }})</span>
                                </span>
                            </div>

                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                                <!-- Stepper Input (- 1 +) -->
                                <div class="inline-flex items-center justify-between rounded-md border border-[#E6E1D6] bg-[#FAF8F5] p-1 sm:w-auto focus-within:border-[#1A362D]">
                                    <button
                                        type="button"
                                        wire:click="decrementQuantity"
                                        @disabled((int) $quantity <= 1)
                                        class="flex h-10 w-10 items-center justify-center rounded-md bg-white text-[#1A362D] border border-transparent hover:border-[#E6E1D6] disabled:opacity-40 disabled:cursor-not-allowed transition"
                                        aria-label="Kurangi jumlah"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                        </svg>
                                    </button>

                                    <label for="detail-quantity" class="sr-only">Jumlah beli</label>
                                    <input
                                        id="detail-quantity"
                                        type="number"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        step="1"
                                        wire:model.live="quantity"
                                        class="w-14 border-0 bg-transparent text-center text-base font-semibold text-[#1A362D] tabular-nums focus:ring-0 p-0"
                                    >

                                    <button
                                        type="button"
                                        wire:click="incrementQuantity"
                                        @disabled((int) $quantity >= $product->stock)
                                        class="flex h-10 w-10 items-center justify-center rounded-md bg-white text-[#1A362D] border border-transparent hover:border-[#E6E1D6] disabled:opacity-40 disabled:cursor-not-allowed transition"
                                        aria-label="Tambah jumlah"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Add to Cart Primary Button -->
                                <button
                                    type="button"
                                    wire:click="addToCart"
                                    wire:loading.attr="disabled"
                                    wire:target="addToCart"
                                    class="flex-1 inline-flex items-center justify-center gap-2 rounded-full bg-[#C0451B] hover:bg-[#A63914] px-6 py-3.5 md:py-4 text-sm md:text-base font-semibold text-white active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#C0451B] focus:ring-offset-2 disabled:opacity-60 transition"
                                >
                                    <span wire:loading.remove wire:target="addToCart" class="inline-flex items-center gap-2">
                                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                        <span>Tambah ke Keranjang</span>
                                    </span>
                                    <span wire:loading wire:target="addToCart" class="inline-flex items-center gap-2">
                                        <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Menambahkan...</span>
                                    </span>
                                </button>
                            </div>

                            <x-input-error :messages="$errors->get('quantity')" class="mt-1" />
                        @endif

                        <!-- Secondary Actions: Wishlist & Share -->
                        <div
                            class="flex flex-wrap items-center gap-2.5 pt-1"
                            x-data="{
                                copied: false,
                                shareProduct() {
                                    const shareUrl = window.location.href;
                                    const shareTitle = {{ json_encode($product->name . ' - Fruitopia Fresh Market') }};
                                    const shareText = {{ json_encode('Beli buah segar ' . $product->name . ' berkualitas premium di Fruitopia!') }};

                                    if (navigator.share && /mobile|android|iphone|ipad/i.test(navigator.userAgent)) {
                                        navigator.share({
                                            title: shareTitle,
                                            text: shareText,
                                            url: shareUrl
                                        }).catch((err) => {
                                            if (err.name !== 'AbortError') {
                                                this.copyUrl(shareUrl);
                                            }
                                        });
                                        return;
                                    }

                                    this.copyUrl(shareUrl);
                                },
                                copyUrl(text) {
                                    if (navigator.clipboard && window.isSecureContext) {
                                        navigator.clipboard.writeText(text).then(() => {
                                            this.onCopiedSuccess();
                                        }).catch(() => {
                                            this.fallbackCopy(text);
                                        });
                                    } else {
                                        this.fallbackCopy(text);
                                    }
                                },
                                fallbackCopy(text) {
                                    const textarea = document.createElement('textarea');
                                    textarea.value = text;
                                    textarea.style.position = 'fixed';
                                    textarea.style.left = '-9999px';
                                    textarea.style.top = '0';
                                    textarea.setAttribute('readonly', '');
                                    document.body.appendChild(textarea);
                                    textarea.focus();
                                    textarea.select();
                                    try {
                                        const successful = document.execCommand('copy');
                                        if (successful) {
                                            this.onCopiedSuccess();
                                        } else {
                                            prompt('Salin tautan buah ini:', text);
                                        }
                                    } catch (err) {
                                        prompt('Salin tautan buah ini:', text);
                                    }
                                    document.body.removeChild(textarea);
                                },
                                onCopiedSuccess() {
                                    this.copied = true;
                                    $dispatch('notify', {
                                        message: 'Tautan {{ addslashes($product->name) }} berhasil disalin!',
                                        type: 'success'
                                    });
                                    setTimeout(() => { this.copied = false; }, 3000);
                                }
                            }"
                        >
                            <button
                                type="button"
                                wire:click="toggleWishlist"
                                wire:loading.attr="disabled"
                                class="inline-flex items-center justify-center gap-2 rounded-full border px-4 py-2 md:py-2.5 text-xs md:text-sm font-medium transition {{ $isWishlisted ? 'border-[#C0451B] bg-[#C0451B]/10 text-[#C0451B]' : 'border-[#E6E1D6] bg-white text-[#1A362D] hover:border-[#1A362D]' }}"
                            >
                                @if ($isWishlisted)
                                    <svg class="h-4 w-4 fill-[#C0451B] text-[#C0451B] shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" />
                                    </svg>
                                    <span>Tersimpan di Favorit</span>
                                @else
                                    <svg class="h-4 w-4 text-[#1A362D] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                    </svg>
                                    <span>Simpan ke Favorit</span>
                                @endif
                            </button>

                            <button
                                type="button"
                                x-on:click="shareProduct()"
                                :class="copied ? 'border-[#1A362D] bg-[#1A362D] text-[#FAF8F5]' : 'border-[#E6E1D6] bg-white text-[#1A362D] hover:border-[#1A362D]'"
                                class="inline-flex items-center justify-center gap-2 rounded-full border px-4 py-2 md:py-2.5 text-xs md:text-sm font-medium transition"
                                title="Bagikan tautan buah ini"
                            >
                                <template x-if="!copied">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
                                    </svg>
                                </template>
                                <template x-if="copied">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                </template>
                                <span x-text="copied ? 'Tautan Disalin' : 'Bagikan'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('livewire.storefront.partials.product-reviews-related')
    </div>
</div>
