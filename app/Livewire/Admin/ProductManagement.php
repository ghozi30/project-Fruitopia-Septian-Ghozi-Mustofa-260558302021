<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin', ['header' => 'Kelola Produk & Stok'])]
#[Title('Kelola Produk & Stok')]
class ProductManagement extends Component
{
    use WithFileUploads;
    use WithPagination;

    /**
     * Available product list filters keyed by their value.
     *
     * @var array<string, string>
     */
    public const STOCK_FILTERS = [
        'all' => 'Semua',
        'low' => 'Stok Menipis',
        'out' => 'Stok Habis',
        'inactive' => 'Nonaktif',
    ];

    /**
     * Available stock management modes keyed by their value.
     *
     * @var array<string, string>
     */
    public const STOCK_MODES = [
        'set' => 'Koreksi Stok Akhir',
        'adjust' => 'Tambah / Kurangi Stok (±)',
    ];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'filter', except: 'all')]
    public string $stockFilter = 'all';

    public bool $showProductModal = false;

    #[Locked]
    public ?int $editingProductId = null;

    #[Locked]
    public ?int $editingOriginalStock = null;

    public string $name = '';

    public int|string $price = '';

    public int|string $stock = 0;

    public string $description = '';

    public bool $is_active = true;

    /**
     * Newly selected product photo (optional while editing).
     *
     * @var TemporaryUploadedFile|null
     */
    public $image = null;

    public bool $showStockModal = false;

    #[Locked]
    public ?int $stockProductId = null;

    public string $stockMode = 'set';

    public int|string $stockAmount = '';

    public ?string $notificationMessage = null;

    public string $notificationType = 'success';

    /**
     * Ensure only administrators can interact with this component on every request.
     */
    public function boot(): void
    {
        $user = Auth::user();

        abort_unless($user?->isAdmin() && $user->is_active, 403, 'Akses ditolak. Anda tidak memiliki hak akses ke halaman ini.');
    }

    /**
     * Reset pagination whenever search or stock filter changes.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'stockFilter'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Validate the uploaded photo immediately so invalid files never break preview rendering.
     */
    public function updatedImage(): void
    {
        $this->validateOnly('image', ['image' => $this->imageRules()]);
    }

    /**
     * Adjust the default input value when switching stock management modes.
     */
    public function updatedStockMode(string $mode): void
    {
        $this->resetValidation('stockAmount');

        if ($mode === 'set' && $this->stockProductId !== null) {
            $currentStock = Product::query()->whereKey($this->stockProductId)->value('stock');
            $this->stockAmount = $currentStock !== null ? (int) $currentStock : 0;

            return;
        }

        $this->stockAmount = '';
    }

    /**
     * Open the modal form to create a new product.
     */
    public function create(): void
    {
        $this->resetProductForm();

        $this->showProductModal = true;
    }

    /**
     * Open the modal form pre-filled with an existing product.
     */
    public function edit(int $productId): void
    {
        $product = Product::query()->findOrFail($productId);

        $this->resetProductForm();

        $this->editingProductId = $product->id;
        $this->editingOriginalStock = $product->stock;
        $this->name = $product->name;
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->description = $product->description;
        $this->is_active = $product->is_active;

        $this->showProductModal = true;
    }

    /**
     * Persist the product form (create a new product or update an existing one).
     */
    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'price' => ['required', 'integer', 'min:100', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'description' => ['required', 'string', 'max:5000'],
            'is_active' => ['boolean'],
            'image' => $this->imageRules(),
        ]);

        $replacedImagePath = null;
        $storedImagePath = null;

        if ($this->image instanceof TemporaryUploadedFile) {
            $storedImagePath = $this->image->store('products', 'public');

            if ($storedImagePath === false) {
                throw ValidationException::withMessages([
                    'image' => 'Foto produk gagal disimpan. Silakan coba lagi.',
                ]);
            }
        }

        $isNewProduct = $this->editingProductId === null;

        DB::transaction(function () use ($validated, $storedImagePath, &$replacedImagePath, &$isNewProduct): void {
            $product = $this->editingProductId !== null
                ? Product::query()->lockForUpdate()->findOrFail($this->editingProductId)
                : new Product;

            $isNewProduct = ! $product->exists;

            $attributes = [
                'name' => trim($validated['name']),
                'price' => (int) $validated['price'],
                'description' => trim($validated['description']),
                'is_active' => (bool) $validated['is_active'],
            ];

            if ($isNewProduct || $product->name !== $attributes['name']) {
                $attributes['slug'] = Product::generateUniqueSlug($attributes['name'], $product->id);
            }

            if ($isNewProduct || (int) $validated['stock'] !== $this->editingOriginalStock) {
                $attributes['stock'] = (int) $validated['stock'];
            }

            if ($storedImagePath !== null) {
                if ($product->hasCustomImage()) {
                    $replacedImagePath = $product->image;
                }

                $attributes['image'] = $storedImagePath;
            }

            $product->fill($attributes)->save();
        });

        if ($replacedImagePath !== null) {
            Storage::disk('public')->delete($replacedImagePath);
        }

        $this->closeProductModal();

        $this->notify(
            $isNewProduct ? 'Produk baru berhasil ditambahkan.' : 'Perubahan produk berhasil disimpan.',
        );
    }

    /**
     * Close the product modal and reset its state.
     */
    public function closeProductModal(): void
    {
        $this->resetProductForm();

        $this->showProductModal = false;
    }

    /**
     * Open the quick stock management modal for a product.
     */
    public function manageStock(int $productId): void
    {
        $product = Product::query()->findOrFail($productId);

        $this->resetValidation();

        $this->stockProductId = $product->id;
        $this->stockMode = 'set';
        $this->stockAmount = $product->stock;
        $this->showStockModal = true;
    }

    /**
     * Apply a quick stock adjustment or direct final stock correction.
     */
    public function saveStock(): void
    {
        $this->validate([
            'stockMode' => ['required', Rule::in(array_keys(self::STOCK_MODES))],
            'stockAmount' => $this->stockMode === 'set'
                ? ['required', 'integer', 'min:0', 'max:100000']
                : ['required', 'integer', 'not_in:0', 'between:-100000,100000'],
        ]);

        $product = DB::transaction(function (): Product {
            $product = Product::query()->lockForUpdate()->findOrFail($this->stockProductId);

            $amount = (int) $this->stockAmount;
            $newStock = $this->stockMode === 'set' ? $amount : $product->stock + $amount;

            if ($newStock < 0) {
                throw ValidationException::withMessages([
                    'stockAmount' => "Stok akhir tidak boleh negatif. Stok saat ini {$product->stock}, sehingga pengurangan maksimal -{$product->stock}.",
                ]);
            }

            if ($newStock > 100000) {
                throw ValidationException::withMessages([
                    'stockAmount' => 'Stok akhir melebihi batas maksimal 100.000.',
                ]);
            }

            $product->update(['stock' => $newStock]);

            return $product;
        });

        $this->closeStockModal();

        $this->notify("Stok {$product->name} berhasil diperbarui menjadi {$product->stock}.");
    }

    /**
     * Close the stock management modal and clear its state.
     */
    public function closeStockModal(): void
    {
        $this->reset(['stockProductId', 'stockMode', 'stockAmount']);
        $this->resetValidation();

        $this->showStockModal = false;
    }

    /**
     * Dismiss the inline alert banner.
     */
    public function dismissNotification(): void
    {
        $this->notificationMessage = null;
    }

    /**
     * Delete a product permanently when never ordered, or deactivate it when order history exists.
     */
    public function deleteProduct(int $productId): void
    {
        $product = Product::query()->findOrFail($productId);

        if (! $product->canBeDeletedPermanently()) {
            $product->update(['is_active' => false]);

            $this->notify('Produk pernah dipesan. Produk dinonaktifkan agar riwayat pesanan tetap aman.', 'warning');

            return;
        }

        $imagePath = $product->hasCustomImage() ? $product->image : null;

        $product->delete();

        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }

        $this->notify('Produk berhasil dihapus permanen.');
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): View
    {
        return view('livewire.admin.product-management', [
            'products' => $this->filteredProducts(),
            'stockSummary' => $this->stockSummary(),
            'editingProduct' => $this->editingProductId !== null ? Product::query()->find($this->editingProductId) : null,
            'stockProduct' => $this->stockProductId !== null ? Product::query()->find($this->stockProductId) : null,
        ]);
    }

    /**
     * Query the paginated product list matching the current search keyword and filter.
     *
     * @return LengthAwarePaginator<int, Product>
     */
    protected function filteredProducts(): LengthAwarePaginator
    {
        $keyword = trim($this->search);
        $escapedKeyword = addcslashes($keyword, '%_\\');

        return Product::query()
            ->when($keyword !== '', fn (Builder $query) => $query->whereLike('name', "%{$escapedKeyword}%"))
            ->when($this->stockFilter === 'low', fn (Builder $query) => $query->lowStock())
            ->when($this->stockFilter === 'out', fn (Builder $query) => $query->outOfStock())
            ->when($this->stockFilter === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->latest('id')
            ->paginate(10);
    }

    /**
     * Count products per category for the summary badges.
     *
     * @return array{all: int, low: int, out: int, inactive: int}
     */
    protected function stockSummary(): array
    {
        $lowThreshold = Product::LOW_STOCK_THRESHOLD;

        $row = Product::query()
            ->selectRaw('COUNT(*) as total_all')
            ->selectRaw('SUM(CASE WHEN stock BETWEEN 1 AND ? THEN 1 ELSE 0 END) as total_low', [$lowThreshold])
            ->selectRaw('SUM(CASE WHEN stock <= 0 THEN 1 ELSE 0 END) as total_out')
            ->selectRaw('SUM(CASE WHEN is_active = ? THEN 1 ELSE 0 END) as total_inactive', [false])
            ->first();

        return [
            'all' => (int) ($row->total_all ?? 0),
            'low' => (int) ($row->total_low ?? 0),
            'out' => (int) ($row->total_out ?? 0),
            'inactive' => (int) ($row->total_inactive ?? 0),
        ];
    }

    /**
     * Validation rules for the uploaded product image.
     *
     * @return list<string>
     */
    protected function imageRules(): array
    {
        return [
            $this->editingProductId !== null ? 'nullable' : 'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ];
    }

    /**
     * Reset all product form inputs and validation errors.
     */
    protected function resetProductForm(): void
    {
        $this->reset([
            'editingProductId',
            'editingOriginalStock',
            'name',
            'price',
            'stock',
            'description',
            'is_active',
            'image',
        ]);

        $this->resetValidation();
    }

    /**
     * Display both an inline alert banner and a floating browser toast notification.
     */
    protected function notify(string $message, string $type = 'success'): void
    {
        $this->notificationMessage = $message;
        $this->notificationType = $type;

        $this->dispatch('notify', message: $message, type: $type);
    }

    /**
     * Validation error messages in Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'name.min' => 'Nama buah minimal 3 karakter.',
            'name.max' => 'Nama buah maksimal 255 karakter.',
            'price.min' => 'Harga minimal Rp 100.',
            'price.max' => 'Harga maksimal Rp 100.000.000.',
            'stock.min' => 'Stok akhir tidak boleh negatif (minimal 0).',
            'stock.max' => 'Stok maksimal 100.000.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
            'image.required' => 'Foto produk wajib diunggah.',
            'image.image' => 'File harus berupa gambar (JPG, JPEG, PNG, atau WEBP).',
            'image.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB (2048 KB).',
            'stockAmount.min' => 'Stok akhir tidak boleh negatif (minimal 0).',
            'stockAmount.max' => 'Stok akhir maksimal 100.000.',
            'stockAmount.not_in' => 'Jumlah penyesuaian stok tidak boleh 0.',
            'stockAmount.between' => 'Jumlah penyesuaian stok harus di antara -100.000 dan 100.000.',
            'stockMode.in' => 'Mode kelola stok tidak valid.',
        ];
    }

    /**
     * Human-readable validation attribute names in Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'name' => 'Nama buah',
            'price' => 'Harga',
            'stock' => 'Stok',
            'description' => 'Deskripsi',
            'is_active' => 'Status aktif',
            'image' => 'Foto produk',
            'stockMode' => 'Mode kelola stok',
            'stockAmount' => 'Jumlah stok',
        ];
    }
}
