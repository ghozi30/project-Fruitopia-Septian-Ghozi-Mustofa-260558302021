<?php

namespace App\Actions\Order;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CancelOrder
{
    /**
     * Cancel a buyer's own order when it is still in "menunggu" status and restore product stock.
     *
     * @throws ValidationException
     */
    public function cancelByBuyer(User $buyer, int $orderId): Order
    {
        abort_unless($buyer->isBuyer() && $buyer->is_active, 403, 'Akses ditolak.');

        return DB::transaction(function () use ($buyer, $orderId): Order {
            $order = Order::query()->lockForUpdate()->findOrFail($orderId);

            if ($order->user_id !== $buyer->id) {
                abort(403, 'Akses ditolak. Anda tidak memiliki hak akses terhadap pesanan ini.');
            }

            if (! $order->canBeCancelledByBuyer()) {
                throw ValidationException::withMessages([
                    'order' => "Pesanan {$order->order_number} tidak dapat dibatalkan karena statusnya sudah {$order->statusLabel}.",
                ]);
            }

            $this->restoreProductStock($order);

            $order->update([
                'status' => Order::STATUS_DIBATALKAN,
            ]);

            return $order;
        });
    }

    /**
     * Cancel an order as an administrator when in "menunggu" or "diproses" status and restore product stock.
     *
     * @throws ValidationException
     */
    public function cancelByAdmin(User $admin, int $orderId): Order
    {
        abort_unless($admin->isAdmin() && $admin->is_active, 403, 'Akses ditolak.');

        return DB::transaction(function () use ($orderId): Order {
            $order = Order::query()->lockForUpdate()->findOrFail($orderId);

            if ($order->isLocked()) {
                throw ValidationException::withMessages([
                    'order' => "Pesanan {$order->order_number} sudah terkunci ({$order->statusLabel}) dan statusnya tidak dapat diubah lagi.",
                ]);
            }

            if (! $order->canBeCancelledByAdmin()) {
                throw ValidationException::withMessages([
                    'order' => "Pesanan {$order->order_number} tidak dapat dibatalkan karena sedang dalam pengiriman ({$order->statusLabel}).",
                ]);
            }

            $this->restoreProductStock($order);

            $order->update([
                'status' => Order::STATUS_DIBATALKAN,
            ]);

            return $order;
        });
    }

    /**
     * Restore stock quantities for every item belonging to the cancelled order.
     */
    protected function restoreProductStock(Order $order): void
    {
        $items = $order->orderItems()
            ->orderBy('product_id')
            ->get();

        foreach ($items as $item) {
            $product = Product::query()
                ->whereKey($item->product_id)
                ->lockForUpdate()
                ->first();

            $product?->increment('stock', $item->quantity);
        }
    }
}
