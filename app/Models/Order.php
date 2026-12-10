<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIPROSES = 'diproses';

    public const STATUS_DIKIRIM = 'dikirim';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    /**
     * Human-readable labels for every valid order status.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        self::STATUS_MENUNGGU => 'Menunggu',
        self::STATUS_DIPROSES => 'Diproses',
        self::STATUS_DIKIRIM => 'Dikirim',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_number',
        'user_id',
        'total_price',
        'status',
        'shipping_phone',
        'shipping_address',
        'payment_method',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_price' => 'integer',
        ];
    }

    /**
     * Generate a unique invoice / order number (e.g. "INV-20261101-A1B2C3").
     */
    public static function generateUniqueOrderNumber(): string
    {
        do {
            $orderNumber = 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (static::query()->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    /**
     * Determine whether the order is in a terminal (locked) state.
     */
    public function isLocked(): bool
    {
        return in_array($this->status, [self::STATUS_SELESAI, self::STATUS_DIBATALKAN], true);
    }

    /**
     * Determine whether a buyer is allowed to cancel this order.
     */
    public function canBeCancelledByBuyer(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    /**
     * Determine whether an admin is allowed to cancel this order.
     */
    public function canBeCancelledByAdmin(): bool
    {
        return in_array($this->status, [self::STATUS_MENUNGGU, self::STATUS_DIPROSES], true);
    }

    /**
     * Get the next valid forward status in the sequential admin workflow, or null if none.
     */
    public function nextSequentialStatus(): ?string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => self::STATUS_DIPROSES,
            self::STATUS_DIPROSES => self::STATUS_DIKIRIM,
            self::STATUS_DIKIRIM => self::STATUS_SELESAI,
            default => null,
        };
    }

    /**
     * Get the button label for advancing this order to its next sequential status.
     */
    public function nextActionLabel(): ?string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'Proses Pesanan',
            self::STATUS_DIPROSES => 'Kirim Pesanan',
            self::STATUS_DIKIRIM => 'Selesaikan Pesanan',
            default => null,
        };
    }

    /**
     * Get the human-readable Indonesian label for the current status.
     *
     * @return Attribute<string, never>
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::STATUS_LABELS[$this->status] ?? ucfirst($this->status));
    }

    /**
     * Get the total price formatted in Indonesian Rupiah.
     *
     * @return Attribute<string, never>
     */
    protected function formattedTotalPrice(): Attribute
    {
        return Attribute::get(fn (): string => 'Rp '.number_format((int) $this->total_price, 0, ',', '.'));
    }

    /**
     * Get the user that placed the order.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the items for the order.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the reviews submitted for items in this order.
     *
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
