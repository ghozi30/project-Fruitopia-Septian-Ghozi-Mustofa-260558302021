<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Support\Facades\Cache;

class OrderStatusBadgeTracker
{
    /**
     * Buyer order statuses tracked for unread notification badges.
     *
     * @var list<string>
     */
    public const TRACKED_STATUSES = [
        Order::STATUS_MENUNGGU,
        Order::STATUS_DIPROSES,
        Order::STATUS_DIKIRIM,
        Order::STATUS_SELESAI,
        Order::STATUS_DIBATALKAN,
    ];

    /**
     * Get the count of unseen recent order updates per status for a buyer.
     *
     * @return array<string, int>
     */
    public static function unreadCounts(int $userId): array
    {
        $counts = array_fill_keys(self::TRACKED_STATUSES, 0);

        $seen = self::seenMap($userId);

        $orders = Order::query()
            ->where('user_id', $userId)
            ->whereIn('status', self::TRACKED_STATUSES)
            ->where('updated_at', '>=', now()->subDays(7))
            ->get(['id', 'status', 'updated_at']);

        foreach ($orders as $order) {
            $signature = self::signature($order);

            if (($seen[$order->id] ?? null) === $signature) {
                continue;
            }

            $counts[$order->status] = ($counts[$order->status] ?? 0) + 1;
        }

        return $counts;
    }

    /**
     * Get the total unseen recent order updates across all tracked statuses for a buyer.
     */
    public static function totalUnread(int $userId): int
    {
        return array_sum(self::unreadCounts($userId));
    }

    /**
     * Mark all orders currently in the given status tab as seen by the buyer.
     */
    public static function markStatusSeen(int $userId, string $status): void
    {
        if (! in_array($status, self::TRACKED_STATUSES, true)) {
            return;
        }

        $orders = Order::query()
            ->where('user_id', $userId)
            ->where('status', $status)
            ->where('updated_at', '>=', now()->subDays(7))
            ->get(['id', 'status', 'updated_at']);

        if ($orders->isEmpty()) {
            return;
        }

        $seen = self::seenMap($userId);

        foreach ($orders as $order) {
            $seen[$order->id] = self::signature($order);
        }

        self::cacheStore()->forever(self::cacheKey($userId), $seen);
    }

    /**
     * @return array<int, string>
     */
    protected static function seenMap(int $userId): array
    {
        $stored = self::cacheStore()->get(self::cacheKey($userId));

        return is_array($stored) ? $stored : [];
    }

    protected static function cacheStore(): CacheRepository
    {
        $default = (string) config('cache.default', 'database');

        if ($default === 'array' && ! app()->runningUnitTests()) {
            return Cache::store('database');
        }

        return Cache::store($default);
    }

    protected static function signature(Order $order): string
    {
        return $order->status.'|'.(int) ($order->updated_at?->getTimestamp() ?? 0);
    }

    protected static function cacheKey(int $userId): string
    {
        return "buyer_order_seen_signatures:{$userId}";
    }
}
