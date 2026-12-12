    <!-- Modal Form Tambah & Edit Produk (Fitur 12) -->
    @if ($showProductModal)
        <div
            class="fixed inset-0 z-50 overflow-y-auto overscroll-contain"
            role="dialog"
            aria-modal="true"
            aria-labelledby="product-modal-title"
            x-data="{
                init() { document.body.classList.add('overflow-hidden'); },
                destroy() { document.body.classList.remove('overflow-hidden'); }
            }"
            x-on:keydown.escape.window="$wire.closeProductModal()"
        >
            <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
                <!-- Backdrop -->
                <div
                    wire:click="closeProductModal"
                    class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                ></div>

                <!-- Modal Panel -->
                <div class="relative w-full max-w-2xl rounded-3xl bg-white border border-slate-200/90 shadow-2xl overflow-hidden">
                    <!-- Accent Gradient Line -->
                    <div class="h-1.5 w-full bg-gradient-to-r from-emerald-500 via-teal-400 to-amber-400" aria-hidden="true"></div>

                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 bg-slate-50/80">
                        <div>
                            <h3 id="product-modal-title" class="text-lg font-black text-slate-900">
                                {{ $editingProductId ? 'Edit Produk Buah' : 'Tambah Produk Buah Baru' }}
                            </h3>
                            <p class="text-xs text-slate-500">
                                Slug URL akan dibuat secara otomatis dan unik dari nama buah.
                            </p>
                        </div>

                        <button
                            type="button"
                            wire:click="closeProductModal"
                            class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-200/70 hover:text-slate-700 transition"
                            aria-label="Tutup modal"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="save" class="p-6 space-y-5">
                        <!-- Nama Buah -->
                        <div>
                            <x-input-label for="product-name" value="Nama Buah" />
                            <x-text-input
                                id="product-name"
                                type="text"
                                wire:model="name"
                                class="mt-1 block w-full"
                                placeholder="Contoh: Mangga Harum Manis Super"
                                required
                            />
                            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                        </div>

                        <!-- Harga, Satuan & Stok -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="product-price" value="Harga Satuan (Rp)" />
                                <x-text-input
                                    id="product-price"
                                    type="number"
                                    min="100"
                                    step="1"
                                    wire:model="price"
                                    class="mt-1 block w-full"
                                    placeholder="Contoh: 25000"
                                    required
                                />
                                <x-input-error :messages="$errors->get('price')" class="mt-1.5" />
                            </div>

                            <div>
                                <x-input-label for="product-unit" value="Satuan Jual" />
                                <select
                                    id="product-unit"
                                    wire:model="unit"
                                    class="mt-1 block w-full rounded-md border-[#E6DFD5] bg-white px-3 py-2 text-sm text-[#16382B] focus:border-[#16382B] focus:ring-[#16382B]"
                                >
                                    @foreach (\App\Models\Product::UNIT_OPTIONS as $unitValue => $unitLabel)
                                        <option value="{{ $unitValue }}">{{ $unitLabel }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('unit')" class="mt-1.5" />
                            </div>

                            <div>
                                <x-input-label for="product-stock" value="Stok Awal / Saat Ini" />
                                <x-text-input
                                    id="product-stock"
                                    type="number"
                                    min="0"
                                    step="1"
                                    wire:model="stock"
                                    class="mt-1 block w-full"
                                    placeholder="0"
                                    required
                                />
                                <x-input-error :messages="$errors->get('stock')" class="mt-1.5" />
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <x-input-label for="product-description" value="Deskripsi Kesegaran & Detail Buah" />
                            <textarea
                                id="product-description"
                                rows="3"
                                wire:model="description"
                                class="mt-1 block w-full rounded-2xl border-slate-300 text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                placeholder="Jelaskan kualitas, rasa, berat per kemasan, dan asal kebun buah..."
                                required
                            ></textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-1.5" />
                        </div>

                        <!-- Upload & Pratinjau Foto Instan -->
                        <div>
                            <x-input-label for="product-image" :value="$editingProductId ? 'Foto Produk (Opsional saat Edit)' : 'Foto Produk'" />

                            <div class="mt-2 flex flex-col sm:flex-row items-start sm:items-center gap-4 rounded-3xl border border-dashed border-slate-300 bg-slate-50/70 p-4">
                                <div class="h-24 w-24 shrink-0 overflow-hidden rounded-2xl border border-slate-200 bg-white flex items-center justify-center shadow-sm">
                                    @if ($image && method_exists($image, 'isPreviewable') && $image->isPreviewable() && ! $errors->has('image'))
                                        <img
                                            src="{{ $image->temporaryUrl() }}"
                                            alt="Pratinjau foto baru"
                                            class="h-full w-full object-cover"
                                        >
                                    @elseif ($editingProduct && $editingProduct->imageUrl)
                                        <img
                                            src="{{ $editingProduct->imageUrl }}"
                                            alt="{{ $editingProduct->name }}"
                                            class="h-full w-full object-cover"
                                        >
                                    @else
                                        <div class="text-center text-slate-400 p-2">
                                            <svg class="mx-auto h-7 w-7 text-emerald-500/70" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                            </svg>
                                            <span class="mt-1 block text-[10px] font-medium">Preview</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1 space-y-1.5 w-full">
                                    <input
                                        id="product-image"
                                        type="file"
                                        wire:model="image"
                                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                        class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-emerald-600 file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-emerald-700 cursor-pointer shadow-sm"
                                    >
                                    <p class="text-xs text-slate-500">
                                        Format JPG, JPEG, PNG, atau WEBP (Maksimal 2 MB).
                                        @if ($editingProductId)
                                            Biarkan kosong jika tetap menggunakan foto lama.
                                        @endif
                                    </p>
                                    <div wire:loading wire:target="image" class="text-xs font-semibold text-emerald-600">
                                        Memuat pratinjau foto...
                                    </div>
                                </div>
                            </div>

                            <x-input-error :messages="$errors->get('image')" class="mt-1.5" />
                        </div>

                        <!-- Status Aktif Toggle -->
                        <label for="product-is-active" class="flex items-center justify-between cursor-pointer rounded-2xl border border-slate-200/80 bg-slate-50/80 px-4 py-3">
                            <div>
                                <span class="block text-sm font-bold text-slate-900">Tampilkan Produk di Katalog (Aktif)</span>
                                <span class="block text-xs text-slate-600">Nonaktifkan jika produk sedang tidak dijual sementara waktu.</span>
                            </div>
                            <input
                                id="product-is-active"
                                type="checkbox"
                                wire:model="is_active"
                                class="h-5 w-5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                            >
                        </label>

                        <!-- Modal Footer -->
                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                            <x-secondary-button wire:click="closeProductModal">
                                Batal
                            </x-secondary-button>

                            <x-primary-button wire:loading.attr="disabled" wire:target="save,image">
                                <span wire:loading.remove wire:target="save">
                                    {{ $editingProductId ? 'Simpan Perubahan' : 'Simpan Produk' }}
                                </span>
                                <span wire:loading wire:target="save">
                                    Menyimpan...
                                </span>
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Kelola & Koreksi Stok Cepat (Fitur 13) -->
    @if ($showStockModal && $stockProduct)
        <div
            class="fixed inset-0 z-50 overflow-y-auto overscroll-contain"
            role="dialog"
            aria-modal="true"
            aria-labelledby="stock-modal-title"
            x-data="{
                init() { document.body.classList.add('overflow-hidden'); },
                destroy() { document.body.classList.remove('overflow-hidden'); }
            }"
            x-on:keydown.escape.window="$wire.closeStockModal()"
        >
            <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
                <!-- Backdrop -->
                <div
                    wire:click="closeStockModal"
                    class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                ></div>

                <!-- Modal Panel -->
                <div class="relative w-full max-w-md rounded-3xl bg-white border border-slate-200/90 shadow-2xl overflow-hidden">
                    <!-- Accent Gradient Line -->
                    <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-emerald-500 to-teal-500" aria-hidden="true"></div>

                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 bg-slate-50/80">
                        <div>
                            <h3 id="stock-modal-title" class="text-lg font-black text-slate-900">
                                Kelola Stok Cepat
                            </h3>
                            <p class="text-xs font-semibold text-emerald-700 truncate">
                                {{ $stockProduct->name }}
                            </p>
                        </div>

                        <button
                            type="button"
                            wire:click="closeStockModal"
                            class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-200/70 hover:text-slate-700 transition"
                            aria-label="Tutup modal stok"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:submit="saveStock" class="p-6 space-y-5">
                        <!-- Current Stock Info -->
                        <div class="flex items-center justify-between rounded-2xl bg-slate-50 border border-slate-200/80 px-4 py-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Stok Saat Ini</span>
                            <span class="text-xl font-black text-slate-900">{{ $stockProduct->stock }} unit</span>
                        </div>

                        <!-- Mode Selection -->
                        <div>
                            <x-input-label value="Pilih Mode Kelola Stok" class="mb-2" />
                            <div class="grid grid-cols-2 gap-2.5">
                                @foreach (\App\Livewire\Admin\ProductManagement::STOCK_MODES as $modeKey => $modeLabel)
                                    <button
                                        type="button"
                                        wire:click="$set('stockMode', '{{ $modeKey }}')"
                                        class="rounded-2xl border px-3 py-2.5 text-xs font-bold transition {{ $stockMode === $modeKey ? 'border-emerald-600 bg-emerald-50 text-emerald-800 ring-2 ring-emerald-600/30 shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}"
                                    >
                                        {{ $modeLabel }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Stock Input -->
                        <div>
                            <x-input-label
                                for="stock-amount-input"
                                :value="$stockMode === 'set' ? 'Jumlah Stok Akhir Baru' : 'Jumlah Penambahan / Pengurangan Stok'"
                            />

                            @if ($stockMode === 'adjust')
                                <div class="mt-1.5 mb-2 flex flex-wrap gap-1.5">
                                    @foreach ([5, 10, 25, 50] as $preset)
                                        <button
                                            type="button"
                                            wire:click="$set('stockAmount', {{ $preset }})"
                                            class="rounded-xl bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 hover:bg-emerald-100 ring-1 ring-inset ring-emerald-600/20 transition"
                                        >
                                            +{{ $preset }} Masuk
                                        </button>
                                    @endforeach
                                    @foreach ([-1, -5] as $preset)
                                        <button
                                            type="button"
                                            wire:click="$set('stockAmount', {{ $preset }})"
                                            class="rounded-xl bg-rose-50 px-2.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-100 ring-1 ring-inset ring-rose-600/20 transition"
                                        >
                                            {{ $preset }} Rusak
                                        </button>
                                    @endforeach
                                </div>
                            @endif

                            <x-text-input
                                id="stock-amount-input"
                                type="number"
                                step="1"
                                wire:model.live="stockAmount"
                                class="mt-1 block w-full"
                                :placeholder="$stockMode === 'set' ? 'Masukkan stok akhir (minimal 0)' : 'Contoh: 15 (masuk) atau -2 (koreksi rusak)'"
                                required
                            />

                            @php
                                $parsedAmount = is_numeric($stockAmount) ? (int) $stockAmount : null;
                                $projectedStock = $parsedAmount !== null
                                    ? ($stockMode === 'set' ? $parsedAmount : $stockProduct->stock + $parsedAmount)
                                    : null;
                            @endphp

                            @if ($projectedStock !== null)
                                <div class="mt-2.5 rounded-xl p-2.5 {{ $projectedStock < 0 ? 'bg-rose-50 border border-rose-200 text-rose-700' : 'bg-slate-50 border border-slate-200 text-slate-700' }} text-xs font-semibold">
                                    Estimasi stok akhir:
                                    <span class="text-sm font-black">{{ $projectedStock }} unit</span>
                                    @if ($projectedStock < 0)
                                        <span class="block mt-0.5 text-rose-600 font-bold">(Tidak valid — stok akhir tidak boleh negatif!)</span>
                                    @endif
                                </div>
                            @endif

                            <x-input-error :messages="$errors->get('stockAmount')" class="mt-1.5" />
                        </div>

                        <!-- Modal Footer -->
                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                            <x-secondary-button wire:click="closeStockModal">
                                Batal
                            </x-secondary-button>

                            <x-primary-button wire:loading.attr="disabled" wire:target="saveStock">
                                Simpan Stok
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
