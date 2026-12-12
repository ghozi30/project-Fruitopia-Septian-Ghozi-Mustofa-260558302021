<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * Bundled default image path that must never be deleted from storage.
     */
    public const DEFAULT_IMAGE = 'products/default-fruit.jpg';

    /**
     * Bundled seeder image paths that must never be deleted when managing products.
     *
     * @var list<string>
     */
    public const SEEDER_IMAGES = [
        self::DEFAULT_IMAGE,
        'products/apel-fuji.jpg',
        'products/mangga-harum-manis.jpg',
        'products/jeruk-ponkam.jpg',
        'products/pisang-cavendish.jpg',
        'products/anggur-red-globe.jpg',
        'products/semangka-tanpa-biji.jpg',
        'products/alpukat-mentega.jpg',
        'products/stroberi-ciwidey.jpg',
        'products/durian-monthong.jpg',
        'products/melon-golden.jpg',
        'products/naga-merah.jpg',
        'products/kiwi-zespri.jpg',
    ];

    /**
     * Maximum stock quantity (inclusive) flagged as "Stok Menipis".
     */
    public const LOW_STOCK_THRESHOLD = 5;

    /**
     * Default selling unit for products.
     */
    public const DEFAULT_UNIT = 'kg';

    /**
     * Supported selling unit options keyed by unit value.
     *
     * @var array<string, string>
     */
    public const UNIT_OPTIONS = [
        'kg' => 'kg (per kilogram)',
        'pack' => 'pack (per kemasan)',
        'buah' => 'buah (per buah utuh)',
        'sisir' => 'sisir (per sisir)',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'unit',
        'image',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if product can be permanently deleted without violating order history.
     */
    public function canBeDeletedPermanently(): bool
    {
        return ! $this->orderItems()->exists();
    }

    /**
     * Get the normalized display unit label for this product.
     */
    public function unitLabel(): string
    {
        $unit = strtolower(trim((string) $this->unit));

        return array_key_exists($unit, self::UNIT_OPTIONS) ? $unit : self::DEFAULT_UNIT;
    }

    /**
     * Determine if the product is out of stock.
     */
    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }

    /**
     * Determine if the product stock is running low (1 up to LOW_STOCK_THRESHOLD).
     */
    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock <= self::LOW_STOCK_THRESHOLD;
    }

    /**
     * Determine if the product uses a custom uploaded photo rather than a bundled seeder image.
     */
    public function hasCustomImage(): bool
    {
        return filled($this->image) && ! in_array($this->image, self::SEEDER_IMAGES, true);
    }

    /**
     * Determine if the product photo file actually exists on the public disk.
     */
    public function hasStoredImageFile(): bool
    {
        if (! filled($this->image)) {
            return false;
        }

        return str_starts_with($this->image, 'products/upload-')
            || Storage::disk('public')->exists($this->image)
            || is_file(public_path('storage/'.$this->image));
    }

    /**
     * Generate a unique URL-friendly slug from the product name.
     */
    public static function generateUniqueSlug(string $name, ?int $ignoreProductId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'produk';
        $slug = $baseSlug;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreProductId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreProductId))
            ->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Scope a query to active products visible in the public storefront.
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Scope a query to products with available stock (> 0).
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function available(Builder $query): void
    {
        $query->where('stock', '>', 0);
    }

    /**
     * Scope a query to products with low stock (1 - LOW_STOCK_THRESHOLD).
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function lowStock(Builder $query): void
    {
        $query->whereBetween('stock', [1, self::LOW_STOCK_THRESHOLD]);
    }

    /**
     * Scope a query to products that are out of stock.
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function outOfStock(Builder $query): void
    {
        $query->where('stock', '<=', 0);
    }

    /**
     * Get the public URL of the product image when the file exists on disk.
     *
     * @return Attribute<string|null, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->hasStoredImageFile()) {
                return null;
            }

            if (str_starts_with((string) $this->image, 'products/upload-')) {
                return route('media.show', ['path' => $this->image]);
            }

            return asset('storage/'.$this->image);
        });
    }

    /**
     * Get the public URL of the WebP variant of the product image when available on disk.
     *
     * @return Attribute<string|null, never>
     */
    protected function webpUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! filled($this->image)) {
                return null;
            }

            $webpPath = preg_replace('/\.(jpe?g|png)$/i', '.webp', (string) $this->image);

            if (! $webpPath || $webpPath === $this->image) {
                return null;
            }

            $exists = Storage::disk('public')->exists($webpPath)
                || is_file(public_path('storage/'.$webpPath));

            return $exists
                ? asset('storage/'.$webpPath)
                : null;
        });
    }

    /**
     * Get the price formatted in Indonesian Rupiah (e.g. "Rp 25.000").
     *
     * @return Attribute<string, never>
     */
    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn (): string => 'Rp '.number_format((int) $this->price, 0, ',', '.'));
    }

    /**
     * Get the order items for the product.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the cart entries containing this product.
     *
     * @return HasMany<Cart, $this>
     */
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Get the wishlist entries containing this product.
     *
     * @return HasMany<Wishlist, $this>
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Get the reviews for the product.
     *
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
