<?php

namespace App\Support;

use App\Models\Cart;
use App\Models\Wishlist;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class BuyerSectionBadgeTracker
{
    /**
     * Get the unseen cart item quantity for a buyer (clears once /cart is visited).
     */
    public static function unreadCartCount(int $userId): int
    {
        [$totalQty, $signature] = self::cartSnapshot($userId);

        if ($totalQty === 0) {
            return 0;
        }

        if (self::getSeen("buyer_cart_seen:{$userId}") === $signature) {
            return 0;
        }

        return $totalQty;
    }

    /**
     * Mark the buyer's current cart contents as seen.
     */
    public static function markCartSeen(int $userId): void
    {
        [, $signature] = self::cartSnapshot($userId);

        self::putSeen("buyer_cart_seen:{$userId}", $signature);
    }

    /**
     * Get the unseen wishlist count for a buyer (clears once /wishlist is visited).
     */
    public static function unreadWishlistCount(int $userId): int
    {
        [$totalCount, $signature] = self::wishlistSnapshot($userId);

        if ($totalCount === 0) {
            return 0;
        }

        if (self::getSeen("buyer_wishlist_seen:{$userId}") === $signature) {
            return 0;
        }

        return $totalCount;
    }

    /**
     * Mark the buyer's current wishlist contents as seen.
     */
    public static function markWishlistSeen(int $userId): void
    {
        [, $signature] = self::wishlistSnapshot($userId);

        self::putSeen("buyer_wishlist_seen:{$userId}", $signature);
    }

    /**
     * @return array{0: int, 1: string}
     */
    protected static function cartSnapshot(int $userId): array
    {
        $row = Cart::query()
            ->where('user_id', $userId)
            ->selectRaw('COALESCE(SUM(quantity), 0) as total_qty, MAX(updated_at) as latest_update')
            ->first();

        $totalQty = (int) ($row->total_qty ?? 0);
        $latestUpdate = (string) ($row->latest_update ?? '');

        return [$totalQty, "{$totalQty}|{$latestUpdate}"];
    }

    /**
     * @return array{0: int, 1: string}
     */
    protected static function wishlistSnapshot(int $userId): array
    {
        $row = Wishlist::query()
            ->where('user_id', $userId)
            ->whereHas('product', fn (Builder $query) => $query->active())
            ->selectRaw('COUNT(*) as total_count, MAX(id) as max_id')
            ->first();

        $totalCount = (int) ($row->total_count ?? 0);
        $maxId = (int) ($row->max_id ?? 0);

        return [$totalCount, "{$totalCount}|{$maxId}"];
    }

    protected static function getSeen(string $key): ?string
    {
        $value = self::cacheStore()->get($key);

        return is_string($value) ? $value : null;
    }

    protected static function putSeen(string $key, string $signature): void
    {
        self::cacheStore()->forever($key, $signature);
    }

    protected static function cacheStore(): CacheRepository
    {
        $default = (string) config('cache.default', 'database');

        if ($default === 'array' && ! app()->runningUnitTests() && Schema::hasTable('cache')) {
            return Cache::store('database');
        }

        return Cache::store($default);
    }
}
