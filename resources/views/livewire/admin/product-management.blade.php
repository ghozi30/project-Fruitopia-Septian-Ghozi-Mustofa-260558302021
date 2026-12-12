<div class="space-y-6">
    <!-- Top Action Bar & Summary Cards -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="font-display text-3xl font-normal text-[#16382B] tracking-tight">
                Daftar Produk &amp; Inventori Buah
            </h2>
            <p class="mt-0.5 text-xs sm:text-sm text-[#55635C]">
                Kelola katalog buah segar, unggah foto produk, dan pantau ketersediaan stok harian.
            </p>
        </div>

        <button
            type="button"
            wire:click="create"
            class="inline-flex items-center justify-center gap-2 shrink-0 rounded-full bg-[#C0451B] hover:bg-[#C94B20] px-5 py-2.5 text-xs sm:text-sm font-semibold text-white active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-[#C0451B] focus:ring-offset-2 transition"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Produk</span>
        </button>
    </div>

    <!-- Stock Summary Filter Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <button
            type="button"
            wire:click="$set('stockFilter', 'all')"
            class="group text-left rounded-xl p-4 sm:p-5 border transition-colors {{ $stockFilter === 'all' ? 'bg-[#16382B] text-[#FAF7F2] border-[#16382B]' : 'bg-white text-[#16382B] border-[#E6DFD5] hover:border-[#16382B]' }}"
        >
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] {{ $stockFilter === 'all' ? 'text-[#FAF7F2]/75' : 'text-[#55635C]' }}">
                Semua Produk
            </p>
            <p class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight tabular-nums">{{ $stockSummary['all'] }}</p>
            <p class="mt-1 text-[11px] {{ $stockFilter === 'all' ? 'text-[#FAF7F2]/70' : 'text-[#55635C]' }}">Total varian buah</p>
        </button>

        <button
            type="button"
            wire:click="$set('stockFilter', 'low')"
            class="group text-left rounded-xl p-4 sm:p-5 border transition-colors {{ $stockFilter === 'low' ? 'bg-[#C0451B] text-white border-[#C0451B]' : 'bg-white text-[#16382B] border-[#E6DFD5] hover:border-[#C0451B]' }}"
        >
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] {{ $stockFilter === 'low' ? 'text-white/85' : 'text-[#55635C]' }}">
                Stok Menipis (1-5)
            </p>
            <p class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight tabular-nums {{ $stockFilter === 'low' ? 'text-white' : ($stockSummary['low'] > 0 ? 'text-[#C0451B]' : 'text-[#16382B]') }}">{{ $stockSummary['low'] }}</p>
            <p class="mt-1 text-[11px] {{ $stockFilter === 'low' ? 'text-white/80' : 'text-[#55635C]' }}">Butuh segera restok</p>
        </button>

        <button
            type="button"
            wire:click="$set('stockFilter', 'out')"
            class="group text-left rounded-xl p-4 sm:p-5 border transition-colors {{ $stockFilter === 'out' ? 'bg-[#C0451B] text-white border-[#C0451B]' : 'bg-white text-[#16382B] border-[#E6DFD5] hover:border-[#C0451B]' }}"
        >
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] {{ $stockFilter === 'out' ? 'text-white/85' : 'text-[#55635C]' }}">
                Stok Habis (0)
            </p>
            <p class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight tabular-nums {{ $stockFilter === 'out' ? 'text-white' : ($stockSummary['out'] > 0 ? 'text-[#C0451B]' : 'text-[#16382B]') }}">{{ $stockSummary['out'] }}</p>
            <p class="mt-1 text-[11px] {{ $stockFilter === 'out' ? 'text-white/80' : 'text-[#55635C]' }}">Tidak tampil di katalog</p>
        </button>

        <button
            type="button"
            wire:click="$set('stockFilter', 'inactive')"
            class="group text-left rounded-xl p-4 sm:p-5 border transition-colors {{ $stockFilter === 'inactive' ? 'bg-[#16382B] text-[#FAF7F2] border-[#16382B]' : 'bg-white text-[#16382B] border-[#E6DFD5] hover:border-[#16382B]' }}"
        >
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] {{ $stockFilter === 'inactive' ? 'text-[#FAF7F2]/75' : 'text-[#55635C]' }}">
                    Nonaktif
                </p>
                <span class="hidden" aria-hidden="true">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </span>
            </div>
            <p class="mt-2 text-2xl sm:text-3xl font-black tracking-tight tabular-nums">{{ $stockSummary['inactive'] }}</p>
            <p class="mt-1 text-[11px] {{ $stockFilter === 'inactive' ? 'text-emerald-100/80' : 'text-slate-500' }}">Produk diarsipkan</p>
        </button>
    </div>

    <!-- Floating 5s Notification Trigger -->
    <x-floating-notice
        :message="$notificationMessage"
        :type="$notificationType === 'warning' ? 'warning' : 'success'"
        dismiss="dismissNotification"
    />

    <!-- Search & Filter Toolbar -->
    <div class="rounded-xl bg-white border border-[#E6DFD5] p-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="relative flex-1">
                <label for="admin-product-search" class="sr-only">Cari nama buah segar</label>
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#55635C]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input
                    id="admin-product-search"
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama buah segar (contoh: Apel Fuji, Mangga, Kiwi)..."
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

            <div class="flex items-center gap-2.5">
                <label for="stock-filter-select" class="sr-only">Filter Status &amp; Stok</label>
                <select
                    id="stock-filter-select"
                    wire:model.live="stockFilter"
                    class="rounded-md border-[#E6DFD5] bg-[#FAF7F2] py-2 pl-3 pr-8 text-xs sm:text-sm font-medium text-[#16382B] focus:border-[#16382B] focus:ring-[#16382B]"
                >
                    @foreach (\App\Livewire\Admin\ProductManagement::STOCK_FILTERS as $filterKey => $filterLabel)
                        <option value="{{ $filterKey }}">{{ $filterLabel }}</option>
                    @endforeach
                </select>

                @if ($search !== '' || $stockFilter !== 'all')
                    <button
                        type="button"
                        wire:click="$set('search', ''); $set('stockFilter', 'all')"
                        class="rounded-full border border-[#E6DFD5] bg-white px-4 py-2 text-xs font-medium text-[#C0451B] hover:border-[#C0451B] transition"
                    >
                        Reset
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Real-Time Product List (Mobile/Tablet Cards + Desktop Table; polling pauses while modal open) -->
    <div
        @if (! $showProductModal && ! $showStockModal)
            wire:poll.30s.visible
        @endif
        class="space-y-4"
    >
        @if ($products->isEmpty())
            <div class="rounded-xl bg-white border border-[#E6DFD5] px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#E4EFE8] border border-[#D0E2D7] text-[#16382B]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                </div>
                <h3 class="mt-4 font-display text-2xl font-normal text-[#16382B]">Tidak ada produk yang ditemukan</h3>
                <p class="mt-1 text-xs sm:text-sm text-[#55635C] max-w-md mx-auto">
                    Coba ubah kata kunci pencarian atau filter stok, atau tambahkan produk buah baru ke katalog Fruitopia.
                </p>
                <div class="mt-6">
                    <button
                        type="button"
                        wire:click="create"
                        class="inline-flex items-center gap-2 rounded-full bg-[#C0451B] px-5 py-2.5 text-xs sm:text-sm font-semibold text-white hover:bg-[#C94B20] transition"
                    >
                        <span>Tambah Produk Baru</span>
                    </button>
                </div>
            </div>
        @else
            <!-- Mobile & Tablet Product Cards (< 1280px, 2 columns on tablet) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 xl:hidden">
                @foreach ($products as $product)
                    <article
                        wire:key="product-card-{{ $product->id }}"
                        class="flex flex-col justify-between overflow-hidden rounded-xl bg-white border border-[#E6DFD5]"
                    >
                        <div class="p-4 space-y-3">
                            <!-- Photo, Name & Active Status -->
                            <div class="flex items-start gap-3.5">
                                <div
                                    data-fruit-image-frame
                                    class="h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-[#E6DFD5] bg-[#FAF7F2] flex items-center justify-center"
                                >
                                    @if ($product->imageUrl)
                                        <img
                                            onerror="const f = this.closest('[data-fruit-image-frame]'); if (f) { const fb = f.querySelector('[data-fruit-fallback]'); if (fb) fb.classList.remove('hidden'); } this.classList.add('hidden');"
                                            src="{{ $product->imageUrl }}"
                                            alt="{{ $product->name }}"
                                            class="h-full w-full object-cover"
                                        >
                                    @endif

                                    <div
                                        data-fruit-fallback
                                        class="{{ $product->imageUrl ? 'hidden ' : '' }}flex flex-col items-center justify-center text-[#55635C] p-1 text-center"
                                    >
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                        <span class="text-[9px] font-semibold leading-none mt-0.5">No Foto</span>
                                    </div>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#16382B] leading-snug line-clamp-1">
                                            {{ $product->name }}
                                        </p>
                                        @if ($product->is_active)
                                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#E4EFE8] border border-[#D0E2D7] px-2 py-0.5 text-[11px] font-semibold text-[#16382B]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#16382B]"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#FAF7F2] border border-[#E6DFD5] px-2 py-0.5 text-[11px] font-medium text-[#55635C]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#55635C]"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-[#55635C]/80 font-mono truncate">
                                        /{{ $product->slug }}
                                    </p>
                                    @if (filled($product->description))
                                        <p class="mt-1 text-xs text-[#55635C] line-clamp-1">
                                            {{ $product->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Price & Stock Status Box -->
                            <div class="rounded-lg border border-[#E6DFD5] bg-[#FAF7F2] px-3 py-2.5 flex items-center justify-between gap-2">
                                <div>
                                    <span class="block text-[10px] font-semibold uppercase tracking-[0.12em] text-[#55635C]">Harga</span>
                                    <span class="text-sm font-bold text-[#16382B] tabular-nums">
                                        {{ $product->formattedPrice }}
                                        <span class="text-[11px] font-medium text-[#55635C]">/ {{ $product->unitLabel() }}</span>
                                    </span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold tabular-nums {{ $product->isOutOfStock() || $product->isLowStock() ? 'text-[#C0451B]' : 'text-[#16382B]' }}">
                                        Stok: {{ $product->stock }} {{ $product->unitLabel() }}
                                    </span>

                                    @if ($product->stock === 0)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#C0451B]/10 border border-[#C0451B]/25 px-2.5 py-0.5 text-[11px] font-semibold text-[#C0451B]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#C0451B]"></span>
                                            Habis
                                        </span>
                                    @elseif ($product->stock <= 5)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#C0451B]/10 border border-[#C0451B]/25 px-2.5 py-0.5 text-[11px] font-semibold text-[#C0451B]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#C0451B]"></span>
                                            Stok Menipis
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#E4EFE8] border border-[#D0E2D7] px-2.5 py-0.5 text-[11px] font-semibold text-[#16382B]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#16382B]"></span>
                                            Tersedia
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Card Actions Footer -->
                        <div class="border-t border-[#E6DFD5] bg-[#FAF7F2]/60 px-4 py-3 flex items-center gap-2">
                            <button
                                type="button"
                                wire:click="manageStock({{ $product->id }})"
                                class="flex-1 inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-full bg-[#16382B] px-3 py-1.5 text-xs font-semibold text-[#FAF7F2] hover:bg-[#10291F] transition"
                                title="Kelola & Koreksi Stok"
                            >
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5" />
                                </svg>
                                <span>Kelola Stok</span>
                            </button>

                            <button
                                type="button"
                                wire:click="edit({{ $product->id }})"
                                class="inline-flex min-h-[38px] items-center justify-center rounded-full border border-[#E6DFD5] bg-white px-4 py-1.5 text-xs font-semibold text-[#16382B] hover:border-[#16382B] transition"
                            >
                                <span>Edit</span>
                            </button>

                            <button
                                type="button"
                                wire:click="deleteProduct({{ $product->id }})"
                                wire:confirm="Yakin ingin menghapus produk '{{ addslashes($product->name) }}'? Jika produk sudah pernah dipesan, produk akan otomatis dinonaktifkan demi menjaga riwayat pesanan."
                                class="inline-flex min-h-[38px] items-center justify-center rounded-full border border-[#C0451B]/30 bg-[#C0451B]/10 px-3.5 py-1.5 text-xs font-semibold text-[#C0451B] hover:bg-[#C0451B] hover:text-white transition"
                            >
                                <span>Hapus</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Desktop Product Table (>= 1280px) -->
            <div class="hidden xl:block overflow-hidden rounded-xl bg-white border border-[#E6DFD5]">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E6DFD5] text-left">
                        <thead class="bg-[#FAF7F2] text-[11px] font-semibold uppercase tracking-[0.12em] text-[#55635C]">
                            <tr>
                                <th scope="col" class="py-4 pl-6 pr-3">
                                    Produk Buah
                                </th>
                                <th scope="col" class="px-4 py-4">
                                    Harga
                                </th>
                                <th scope="col" class="px-4 py-4">
                                    Stok &amp; Indikator
                                </th>
                                <th scope="col" class="px-4 py-4">
                                    Status
                                </th>
                                <th scope="col" class="py-4 pl-4 pr-6 text-right">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E6DFD5] bg-white">
                            @foreach ($products as $product)
                                <tr wire:key="product-row-{{ $product->id }}" class="hover:bg-[#FAF7F2]/70 transition-colors group">
                                    <!-- Foto & Nama Buah -->
                                    <td class="py-4 pl-6 pr-3">
                                        <div class="flex items-center gap-4">
                                            <div
                                                data-fruit-image-frame
                                                class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-[#E6DFD5] bg-[#FAF7F2] flex items-center justify-center group-hover:scale-105 transition-transform duration-200"
                                            >
                                                @if ($product->imageUrl)
                                                    <img
                                                        onerror="const f = this.closest('[data-fruit-image-frame]'); if (f) { const fb = f.querySelector('[data-fruit-fallback]'); if (fb) fb.classList.remove('hidden'); } this.classList.add('hidden');"
                                                        src="{{ $product->imageUrl }}"
                                                        alt="{{ $product->name }}"
                                                        class="h-full w-full object-cover"
                                                    >
                                                @endif

                                                <div
                                                    data-fruit-fallback
                                                    class="{{ $product->imageUrl ? 'hidden ' : '' }}flex flex-col items-center justify-center text-[#55635C] p-1 text-center"
                                                >
                                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                                    </svg>
                                                    <span class="text-[9px] font-semibold leading-none mt-0.5">No Foto</span>
                                                </div>
                                            </div>

                                            <div class="min-w-0">
                                                <p class="font-semibold text-sm text-[#16382B] truncate group-hover:text-[#C0451B] transition-colors">
                                                    {{ $product->name }}
                                                </p>
                                                <p class="text-xs text-[#55635C]/80 font-mono truncate">
                                                    /{{ $product->slug }}
                                                </p>
                                                <p class="mt-0.5 text-xs text-[#55635C] line-clamp-1 max-w-xs">
                                                    {{ $product->description }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Harga Format Rupiah -->
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <span class="text-sm font-bold text-[#16382B] tabular-nums">
                                            {{ $product->formattedPrice }}
                                        </span>
                                        <span class="text-xs font-medium text-[#55635C]">/ {{ $product->unitLabel() }}</span>
                                    </td>

                                    <!-- Stok & Badge Otomatis -->
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="text-sm font-bold tabular-nums {{ $product->isOutOfStock() || $product->isLowStock() ? 'text-[#C0451B]' : 'text-[#16382B]' }}">
                                                {{ $product->stock }} <span class="text-xs font-medium text-[#55635C]">{{ $product->unitLabel() }}</span>
                                            </span>

                                            @if ($product->stock === 0)
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#C0451B]/10 px-2.5 py-0.5 text-xs font-semibold text-[#C0451B] border border-[#C0451B]/25">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#C0451B]"></span>
                                                    Habis
                                                </span>
                                            @elseif ($product->stock <= 5)
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#C0451B]/10 px-2.5 py-0.5 text-xs font-semibold text-[#C0451B] border border-[#C0451B]/25">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#C0451B]"></span>
                                                    Stok Menipis
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E4EFE8] px-2.5 py-0.5 text-xs font-semibold text-[#16382B] border border-[#D0E2D7]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#16382B]"></span>
                                                    Tersedia
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Status Aktif / Nonaktif -->
                                    <td class="whitespace-nowrap px-4 py-4">
                                        @if ($product->is_active)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-[#E4EFE8] px-2.5 py-1 text-xs font-semibold text-[#16382B] border border-[#D0E2D7]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#16382B]"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-[#FAF7F2] px-2.5 py-1 text-xs font-medium text-[#55635C] border border-[#E6DFD5]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#55635C]"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Tombol Aksi -->
                                    <td class="whitespace-nowrap py-4 pl-4 pr-6 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <button
                                                type="button"
                                                wire:click="manageStock({{ $product->id }})"
                                                class="inline-flex items-center gap-1 rounded-full bg-[#16382B] px-3 py-1.5 text-xs font-semibold text-[#FAF7F2] hover:bg-[#10291F] transition"
                                                title="Kelola & Koreksi Stok"
                                            >
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5" />
                                                </svg>
                                                <span>Kelola Stok</span>
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="edit({{ $product->id }})"
                                                class="inline-flex items-center gap-1 rounded-full border border-[#E6DFD5] bg-white px-3 py-1.5 text-xs font-semibold text-[#16382B] hover:border-[#16382B] transition"
                                            >
                                                <span>Edit</span>
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="deleteProduct({{ $product->id }})"
                                                wire:confirm="Yakin ingin menghapus produk '{{ addslashes($product->name) }}'? Jika produk sudah pernah dipesan, produk akan otomatis dinonaktifkan demi menjaga riwayat pesanan."
                                                class="inline-flex items-center gap-1 rounded-full border border-[#C0451B]/30 bg-[#C0451B]/10 px-3 py-1.5 text-xs font-semibold text-[#C0451B] hover:bg-[#C0451B] hover:text-white transition"
                                            >
                                                <span>Hapus</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($products->hasPages())
                <div class="rounded-xl border border-[#E6DFD5] bg-white px-4 sm:px-6 py-4">
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </div>

    @include('livewire.admin.partials.product-modals')
</div>
