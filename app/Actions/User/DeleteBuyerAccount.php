<?php

namespace App\Actions\User;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class DeleteBuyerAccount
{
    /**
     * Active order statuses whose reserved product stock must be restored before deletion.
     *
     * @var list<string>
     */
    private const STOCK_RESTORABLE_STATUSES = [
        Order::STATUS_MENUNGGU,
        Order::STATUS_DIPROSES,
        Order::STATUS_DIKIRIM,
    ];

    /**
     * Permanently delete an inactive buyer account along with all of its activity data.
     */
    public function handle(User $admin, int $targetUserId): string
    {
        if (! $admin->isAdmin() || ! $admin->is_active) {
            throw ValidationException::withMessages([
                'user' => 'Hanya Administrator aktif yang dapat menghapus akun pembeli.',
            ]);
        }

        $deletedBuyerName = DB::transaction(function () use ($admin, $targetUserId): string {
            $targetUser = User::query()->lockForUpdate()->findOrFail($targetUserId);

            if ($targetUser->id === $admin->id || $targetUser->isAdmin()) {
                throw ValidationException::withMessages([
                    'user' => 'Akun Administrator tidak dapat dihapus.',
                ]);
            }

            if ($targetUser->is_active) {
                throw ValidationException::withMessages([
                    'user' => 'Nonaktifkan akun pembeli terlebih dahulu sebelum menghapusnya secara permanen.',
                ]);
            }

            $userOrders = Order::query()
                ->with('orderItems')
                ->where('user_id', $targetUser->id)
                ->lockForUpdate()
                ->get();

            $restorableQuantities = [];

            foreach ($userOrders as $order) {
                if (! in_array($order->status, self::STOCK_RESTORABLE_STATUSES, true)) {
                    continue;
                }

                foreach ($order->orderItems as $item) {
                    $productId = (int) $item->product_id;
                    $restorableQuantities[$productId] = ($restorableQuantities[$productId] ?? 0) + (int) $item->quantity;
                }
            }

            if ($restorableQuantities !== []) {
                ksort($restorableQuantities);

                $products = Product::query()
                    ->whereIn('id', array_keys($restorableQuantities))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($restorableQuantities as $productId => $qty) {
                    $product = $products->get($productId);

                    if ($product !== null && $qty > 0) {
                        $product->increment('stock', $qty);
                    }
                }
            }

            $orderIds = $userOrders->pluck('id')->all();

            Review::query()
                ->where('user_id', $targetUser->id)
                ->when($orderIds !== [], fn ($q) => $q->orWhereIn('order_id', $orderIds))
                ->delete();

            Cart::query()->where('user_id', $targetUser->id)->delete();
            Wishlist::query()->where('user_id', $targetUser->id)->delete();

            if ($orderIds !== []) {
                Order::query()->whereIn('id', $orderIds)->delete();
            }

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $targetUser->id)->delete();
            }

            if (Schema::hasTable('password_reset_tokens')) {
                DB::table('password_reset_tokens')->where('email', $targetUser->email)->delete();
            }

            $name = $targetUser->name;
            $targetUserIdCopy = $targetUser->id;

            $targetUser->delete();

            if (Schema::hasTable('cache')) {
                Cache::store((string) config('cache.default', 'database'))
                    ->forget("buyer_order_seen_signatures:{$targetUserIdCopy}");

                if ((string) config('cache.default') === 'array' && ! app()->runningUnitTests()) {
                    Cache::store('database')->forget("buyer_order_seen_signatures:{$targetUserIdCopy}");
                }
            }

            return $name;
        });

        return $deletedBuyerName;
    }
}
