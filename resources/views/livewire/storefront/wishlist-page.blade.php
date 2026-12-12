<div wire:poll.30s.visible class="py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E6DFD3] pb-6">
            <div>
                <h1 class="font-display text-3xl sm:text-5xl font-normal text-[#1A362D] tracking-tight flex flex-wrap items-center gap-3">
                    <span>Wishlist Favorit</span>
                    <span class="font-sans text-xs font-medium text-[#1A362D] bg-[#E6EFE9] border border-[#D2DFD6] px-3 py-1 rounded-full tabular-nums">
                        {{ $wishlistItems->count() }} Buah Tersimpan
                    </span>
                </h1>
                <p class="mt-1.5 text-sm text-[#5C6660]">
                    Simpan buah incaran Anda dan pindahkan ke keranjang kapan pun siap checkout COD.
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <a
                    href="{{ route('cart.index') }}"
                    wire:navigate.hover
                    class="inline-flex items-center gap-2 rounded-full border border-[#E6DFD3] bg-white px-4 py-2 text-xs font-medium text-[#1A362D] hover:border-[#1A362D] transition"
                >
                    <span>Buka Keranjang</span>
                </a>
                <a
                    href="{{ route('home') }}"
                    wire:navigate.hover
                    class="inline-flex items-center gap-2 rounded-full bg-[#1A362D] px-5 py-2 text-xs font-medium text-[#FAF6F0] hover:bg-[#132922] transition"
                >
                    <span>Lihat Katalog</span>
                </a>
            </div>
        </div>

        <!-- Floating 5s Feedback Notification -->
        <x-floating-notice
            :message="$feedbackMessage"
            :type="$feedbackType === 'success' ? 'success' : 'warning'"
            dismiss="dismissFeedback"
        />

        <!-- Wishlist Grid / Empty State -->
        @if ($wishlistItems->isEmpty())
            <div class="rounded-xl bg-white border border-[#E6DFD3] px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#E6EFE9] border border-[#D2DFD6] text-[#1A362D]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                    </svg>
                </div>
                <h2 class="mt-4 font-display text-2xl sm:text-3xl font-normal text-[#1A362D]">Belum ada buah favorit</h2>
                <p class="mt-1.5 text-sm text-[#5C6660] max-w-md mx-auto">
                    Tekan ikon hati pada buah pilihan di katalog untuk menyimpannya di sini.
                </p>
                <div class="mt-6">
                    <a
                        href="{{ route('home') }}"
                        wire:navigate.hover
                        class="inline-flex items-center gap-2 rounded-full bg-[#1A362D] px-6 py-2.5 text-sm font-medium text-[#FAF6F0] hover:bg-[#132922] transition"
                    >
                        <span>Lihat Katalog Buah</span>
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($wishlistItems as $item)
                    @php
                        $product = $item->product;
                    @endphp

                    @if ($product)
                        @php
                            $isSoldOut = $product->isOutOfStock();
                            $avgRating = $product->reviews_count > 0 ? round((float) $product->reviews_avg_rating, 1) : null;
                        @endphp

                        <article
                            wire:key="wishlist-card-{{ $item->id }}"
                            class="group flex flex-col overflow-hidden rounded-xl bg-white border border-[#E6DFD3] hover:border-[#1A362D]/40 transition-colors duration-200"
                        >
                            <!-- Product Photo & Overlay Controls -->
                            <div class="relative aspect-[4/3] w-full overflow-hidden bg-[#FAF6F0]">
                                <a
                                    href="{{ route('products.show', $product->slug) }}"
                                    wire:navigate.hover
                                    class="block h-full w-full"
                                >
                                    <div data-fruit-image-frame class="h-full w-full">
                                        @if ($product->imageUrl)
                                            <img
                                                onerror="const f = this.closest('[data-fruit-image-frame]'); if (f) { const fb = f.querySelector('[data-fruit-fallback]'); if (fb) fb.classList.remove('hidden'); } this.classList.add('hidden');"
                                                src="{{ $product->imageUrl }}"
                                                alt="{{ $product->name }}"
                                                class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105 {{ $isSoldOut ? 'opacity-55 grayscale' : '' }}"
                                            >
                                        @endif

                                        <div
                                            data-fruit-fallback
                                            class="{{ $product->imageUrl ? 'hidden ' : '' }}flex h-full w-full flex-col items-center justify-center bg-[#FAF6F0] p-4 text-center {{ $isSoldOut ? 'opacity-60' : '' }}"
                                        >
                                            <x-application-logo class="h-9 w-9 opacity-80" />
                                            <span class="mt-2 text-xs font-medium text-[#5C6660]">Fruitopia</span>
                                        </div>
                                    </div>
                                </a>

                                <!-- Stock Status Badge -->
                                @if ($isSoldOut)
                                    <div class="pointer-events-none absolute top-3 left-3">
                                        <span class="inline-flex items-center rounded-md bg-[#C0451B] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-white">
                                            Habis
                                        </span>
                                    </div>
                                @elseif ($product->isLowStock())
                                    <div class="pointer-events-none absolute top-3 left-3">
                                        <span class="inline-flex items-center rounded-md bg-[#FAF6F0]/95 border border-[#E6DFD3] px-2.5 py-1 text-[10px] font-semibold text-[#C0451B] tabular-nums">
                                            Sisa {{ $product->stock }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Active Heart Remove Button -->
                                <button
                                    type="button"
                                    wire:click="removeFromWishlist({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="removeFromWishlist({{ $product->id }})"
                                    class="absolute top-3 right-3 z-10 inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#E6DFD3] bg-[#FAF6F0]/95 text-[#C0451B] hover:border-[#C0451B] active:scale-95 transition"
                                    title="Hapus dari favorit"
                                    aria-label="Hapus {{ $product->name }} dari favorit"
                                >
                                    <svg class="h-4 w-4 fill-[#C0451B] text-[#C0451B]" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Card Content -->
                            <div class="flex flex-1 flex-col p-4 sm:p-5">
                                <div class="space-y-1.5 mb-4">
                                    <h2 class="font-display text-xl font-normal text-[#1A362D] leading-snug line-clamp-1">
                                        <a
                                            href="{{ route('products.show', $product->slug) }}"
                                            wire:navigate.hover
                                            class="hover:text-[#C0451B] transition-colors"
                                        >
                                            {{ $product->name }}
                                        </a>
                                    </h2>

                                    <div class="flex items-center justify-between gap-2 text-xs text-[#5C6660]">
                                        <span class="tabular-nums {{ $isSoldOut ? 'text-[#C0451B] font-medium' : '' }}">
                                            {{ $isSoldOut ? 'Stok: 0' : 'Stok: '.$product->stock.' '.$product->unitLabel() }}
                                        </span>

                                        @if ($avgRating !== null)
                                            <div class="inline-flex items-center gap-1 tabular-nums text-[#5C6660]">
                                                <svg class="h-3.5 w-3.5 fill-[#C0451B] text-[#C0451B]" viewBox="0 0 20 20" aria-hidden="true">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                </svg>
                                                <span>{{ number_format($avgRating, 1) }}</span>
                                                <span>({{ $product->reviews_count }})</span>
                                            </div>
                                        @else
                                            <span>Belum ada ulasan</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Price & Action Buttons -->
                                <div class="mt-auto pt-4 border-t border-[#E6DFD3] space-y-3">
                                    <p class="text-base font-semibold text-[#1A362D] tabular-nums">
                                        {{ $product->formattedPrice }}
                                        <span class="text-xs font-normal text-[#5C6660]">/ {{ $product->unitLabel() }}</span>
                                    </p>

                                    <div class="grid grid-cols-2 gap-2">
                                        <button
                                            type="button"
                                            wire:click="removeFromWishlist({{ $product->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="removeFromWishlist({{ $product->id }})"
                                            class="inline-flex items-center justify-center rounded-full border border-[#E6DFD3] bg-[#FAF6F0] px-3 py-2 text-xs font-medium text-[#5C6660] hover:border-[#C0451B] hover:text-[#C0451B] disabled:opacity-50 transition"
                                        >
                                            <span>Hapus</span>
                                        </button>

                                        <button
                                            type="button"
                                            wire:click="addToCart({{ $product->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="addToCart({{ $product->id }})"
                                            @disabled($isSoldOut)
                                            class="inline-flex items-center justify-center rounded-full px-3 py-2 text-xs font-semibold transition {{ $isSoldOut ? 'cursor-not-allowed bg-[#FAF7F2] text-[#55635C]/60 border border-[#E6DFD5]' : 'bg-[#C0451B] text-white hover:bg-[#C94B20]' }}"
                                        >
                                            @if ($isSoldOut)
                                                <span>Habis</span>
                                            @else
                                                <span>+ Keranjang</span>
                                            @endif
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
