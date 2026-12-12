<div wire:poll.30s.visible class="pt-8 pb-24 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Page Heading -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E6E1D6] pb-6">
            <div>
                <h1 class="font-display text-3xl sm:text-5xl font-normal text-[#1A362D] tracking-tight">
                    Keranjang &amp; <em class="italic">Checkout COD</em>
                </h1>
                <p class="mt-1.5 text-sm text-[#5C6660]">
                    Periksa kembali pilihan buah dan alamat pengiriman sebelum membuat pesanan.
                </p>
            </div>

            <a
                href="{{ route('home') }}"
                wire:navigate.hover
                class="inline-flex items-center gap-2 self-start rounded-full border border-[#E6E1D6] bg-white px-4 py-2 text-xs font-medium text-[#1A362D] hover:border-[#1A362D] transition"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Lanjut Belanja</span>
            </a>
        </div>

        <!-- Floating 5s Feedback / Validation Alert -->
        <x-floating-notice
            :message="$feedbackMessage ?? $errors->first('cart')"
            :type="$feedbackType === 'success' && ! $errors->has('cart') ? 'success' : 'warning'"
            :dismiss="$feedbackMessage ? 'dismissFeedback' : null"
        />

        @if ($cartItems->isEmpty())
            <!-- Empty Cart State -->
            <div class="rounded-xl bg-white border border-[#E6E1D6] px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#FAF8F5] border border-[#E6E1D6] text-[#1A362D]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                </div>
                <h2 class="mt-4 font-display text-2xl sm:text-3xl font-normal text-[#1A362D]">Keranjang masih kosong</h2>
                <p class="mt-1.5 text-sm text-[#5C6660] max-w-md mx-auto">
                    Pilih buah segar dari katalog untuk mulai berbelanja dengan pembayaran COD.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a
                        href="{{ route('home') }}"
                        wire:navigate.hover
                        class="inline-flex items-center gap-2 rounded-full bg-[#1A362D] px-6 py-2.5 text-sm font-medium text-[#FAF8F5] hover:bg-[#132922] transition"
                    >
                        <span>Lihat Katalog Buah</span>
                    </a>
                    <a
                        href="{{ route('orders.index') }}"
                        wire:navigate.hover
                        class="inline-flex items-center gap-2 rounded-full border border-[#E6E1D6] bg-[#FAF8F5] px-5 py-2.5 text-sm font-medium text-[#1A362D] hover:border-[#1A362D] transition"
                    >
                        <span>Riwayat Pesanan</span>
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left Column: Cart Items List -->
                <div class="lg:col-span-7 space-y-4">
                    @foreach ($cartItems as $item)
                        @php
                            $product = $item->product;
                            $subtotal = $product ? ((int) $product->price * (int) $item->quantity) : 0;
                            $formattedSubtotal = 'Rp '.number_format($subtotal, 0, ',', '.');
                            $isInsufficientStock = ! $product || ! $product->is_active || $product->stock < $item->quantity;
                        @endphp

                        <div
                            wire:key="cart-item-{{ $item->id }}"
                            class="rounded-xl border p-4 sm:p-5 transition {{ $isInsufficientStock ? 'border-[#C0451B] bg-[#C0451B]/5' : 'border-[#E6E1D6] bg-white' }}"
                        >
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                <!-- Product Thumbnail -->
                                <a
                                    href="{{ $product ? route('products.show', $product->slug) : route('home') }}"
                                    wire:navigate.hover
                                    class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] flex items-center justify-center"
                                >
                                    @if ($product && $product->imageUrl)
                                        <img src="{{ $product->imageUrl }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                    @else
                                        <x-application-logo class="h-8 w-8 opacity-80" />
                                    @endif
                                </a>

                                <!-- Product Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            @if ($product && $product->is_active)
                                                <a
                                                    href="{{ route('products.show', $product->slug) }}"
                                                    wire:navigate.hover
                                                    class="font-display text-xl font-normal text-[#1A362D] hover:text-[#C0451B] transition"
                                                >
                                                    {{ $product->name }}
                                                </a>
                                            @else
                                                <span class="font-display text-xl font-normal text-[#5C6660]">
                                                    {{ $product?->name ?? 'Produk tidak tersedia' }}
                                                </span>
                                            @endif

                                            <p class="mt-0.5 text-sm font-medium text-[#1A362D] tabular-nums">
                                                {{ $product?->formattedPrice ?? 'Rp 0' }} <span class="text-xs font-normal text-[#5C6660]">/ {{ $product?->unitLabel() ?? 'unit' }}</span>
                                            </p>
                                        </div>

                                        <button
                                            type="button"
                                            wire:click="removeItem({{ $item->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="removeItem({{ $item->id }})"
                                            class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 text-xs font-medium text-[#5C6660] hover:text-[#C0451B] hover:bg-[#FAF8F5] disabled:opacity-50 transition"
                                            title="Hapus item dari keranjang"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </div>

                                    <!-- Stock Status & Quantity Controls + Subtotal -->
                                    <div class="mt-3 pt-3 border-t border-[#E6E1D6] flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <!-- Stepper -->
                                            <div class="inline-flex items-center rounded-md border border-[#E6E1D6] bg-[#FAF8F5] p-0.5">
                                                <button
                                                    type="button"
                                                    wire:click="decrementQuantity({{ $item->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="decrementQuantity({{ $item->id }}), incrementQuantity({{ $item->id }})"
                                                    @disabled($item->quantity <= 1)
                                                    class="flex h-9 w-9 items-center justify-center rounded-md text-[#1A362D] hover:bg-white disabled:opacity-40 disabled:cursor-not-allowed transition"
                                                    aria-label="Kurangi jumlah {{ $product?->name }}"
                                                >
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                                    </svg>
                                                </button>

                                                <span class="min-w-9 px-2 text-center text-sm font-semibold text-[#1A362D] tabular-nums">
                                                    {{ $item->quantity }}
                                                </span>

                                                <button
                                                    type="button"
                                                    wire:click="incrementQuantity({{ $item->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="decrementQuantity({{ $item->id }}), incrementQuantity({{ $item->id }})"
                                                    @disabled(! $product || ! $product->is_active || $item->quantity >= $product->stock)
                                                    class="flex h-9 w-9 items-center justify-center rounded-md text-[#1A362D] hover:bg-white disabled:opacity-40 disabled:cursor-not-allowed transition"
                                                    aria-label="Tambah jumlah {{ $product?->name }}"
                                                >
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <!-- Remaining Stock Label -->
                                            @if (! $product || ! $product->is_active)
                                                <span class="text-xs font-semibold text-[#C0451B]">Tidak aktif</span>
                                            @elseif ($product->stock < $item->quantity)
                                                <span class="text-xs font-semibold text-[#C0451B] tabular-nums">
                                                    Sisa stok hanya {{ $product->stock }}
                                                </span>
                                            @else
                                                <span class="text-xs text-[#5C6660] tabular-nums">
                                                    Sisa stok: <strong class="font-medium text-[#1A362D]">{{ $product->stock }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="text-right">
                                            <span class="block text-[11px] text-[#5C6660]">Subtotal</span>
                                            <span class="text-base font-semibold text-[#1A362D] tabular-nums">{{ $formattedSubtotal }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Right Column: COD Checkout Form & Order Summary -->
                <div class="lg:col-span-5">
                    <form
                        id="checkout-cod-form"
                        wire:submit="checkout"
                        class="sticky top-24 rounded-xl bg-white border border-[#E6DFD5] p-5 sm:p-7 space-y-5"
                    >
                        <div class="pb-4 border-b border-[#E6E1D6]">
                            <h2 class="font-display text-2xl font-normal text-[#1A362D]">
                                Ringkasan &amp; Pengiriman COD
                            </h2>
                            <p class="mt-1 text-xs text-[#5C6660] leading-relaxed">
                                @if (blank(auth()->user()?->phone) || blank(auth()->user()?->address))
                                    Nomor HP dan alamat pengiriman akan otomatis disimpan ke profil Anda.
                                @else
                                    Data penerima terisi otomatis dari profil Anda dan dapat disesuaikan.
                                @endif
                            </p>
                        </div>

                        <!-- Recipient Phone -->
                        <div>
                            <x-input-label for="shipping-phone" value="Nomor HP Penerima (Aktif / WhatsApp)" />
                            <x-text-input
                                id="shipping-phone"
                                type="text"
                                wire:model="shipping_phone"
                                class="mt-1.5 block w-full text-sm"
                                placeholder="Contoh: 081234567890"
                                required
                            />
                            <x-input-error :messages="$errors->get('shipping_phone')" class="mt-1.5" />
                        </div>

                        <!-- Complete Shipping Address -->
                        <div>
                            <x-input-label for="shipping-address" value="Alamat Pengiriman Lengkap" />
                            <textarea
                                id="shipping-address"
                                rows="3"
                                wire:model="shipping_address"
                                class="mt-1.5 block w-full rounded-md border-[#E6E1D6] bg-[#FAF8F5] text-sm text-[#1A362D] placeholder-[#5C6660] focus:border-[#1A362D] focus:ring-[#1A362D]"
                                placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, dan patokan..."
                                required
                            ></textarea>
                            <x-input-error :messages="$errors->get('shipping_address')" class="mt-1.5" />
                        </div>

                        <!-- Locked COD Payment Method -->
                        <div class="rounded-lg border border-[#D2DFD6] bg-[#E6EFE9] p-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-[#1A362D] text-[#FAF8F5] font-semibold text-xs">
                                    COD
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-[#1A362D]">COD (Bayar di Tempat)</p>
                                    <p class="text-xs text-[#5C6660]">Siapkan uang tunai saat kurir tiba.</p>
                                </div>
                            </div>
                            <span class="rounded-full border border-[#E6E1D6] bg-white px-2.5 py-0.5 text-[11px] font-medium text-[#5C6660]">
                                Terkunci
                            </span>
                        </div>

                        <!-- Total Price Breakdown -->
                        <div class="border-t border-[#E6E1D6] pt-4 space-y-2.5">
                            <div class="flex items-center justify-between text-sm text-[#5C6660]">
                                <span>Total Buah ({{ $totalUnits }} unit)</span>
                                <span class="font-medium text-[#1A362D] tabular-nums">{{ $formattedTotalPrice }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm text-[#5C6660]">
                                <span>Ongkos Kirim</span>
                                <span class="font-medium text-[#1A362D]">Gratis (Pengiriman Lokal)</span>
                            </div>
                            <div class="flex items-center justify-between pt-3 border-t border-[#E6E1D6]">
                                <span class="text-sm font-semibold text-[#1A362D]">Total Pembayaran</span>
                                <span class="text-2xl font-semibold text-[#1A362D] tabular-nums">{{ $formattedTotalPrice }}</span>
                            </div>
                        </div>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="checkout"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#C0451B] hover:bg-[#C94B20] px-6 py-3.5 text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[#C0451B] focus:ring-offset-2 disabled:opacity-65 disabled:cursor-not-allowed transition"
                        >
                            <span wire:loading.remove wire:target="checkout" class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <span>Buat Pesanan (COD)</span>
                            </span>
                            <span wire:loading.inline-flex wire:target="checkout" class="items-center gap-2">
                                <svg class="h-4 w-4 animate-spin text-[#FAF8F5] shrink-0" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                <span>Memproses Pesanan...</span>
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <!-- Mobile Sticky Bottom Checkout Summary Bar -->
    @if ($cartItems->isNotEmpty())
        <div class="sm:hidden fixed inset-x-0 bottom-0 z-30 border-t border-[#E6DFD5] bg-white/95 backdrop-blur-md px-4 py-3">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="block text-[10px] font-medium text-[#55635C]">Total COD ({{ $totalUnits }} unit)</span>
                    <span class="block text-base font-bold text-[#16382B] tabular-nums">{{ $formattedTotalPrice }}</span>
                </div>
                <a
                    href="#checkout-cod-form"
                    class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#C0451B] hover:bg-[#C94B20] px-5 py-2.5 text-xs font-semibold text-white transition shrink-0"
                >
                    <span>Lanjut Checkout</span>
                </a>
            </div>
        </div>
    @endif
</div>
