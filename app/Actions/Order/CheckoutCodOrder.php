<?php

namespace App\Actions\Order;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutCodOrder
{
    /**
     * Atomically validate stock, create a COD order with snapshot prices, decrement stock, and clear the buyer's cart.
     *
     * @throws ValidationException
     */
    public function handle(User $buyer, string $shippingPhone, string $shippingAddress): Order
    {
        abort_unless($buyer->isBuyer() && $buyer->is_active, 403, 'Akses ditolak. Akun Anda tidak aktif atau bukan pembeli.');

        return DB::transaction(function () use ($buyer, $shippingPhone, $shippingAddress): Order {
            $cartItems = Cart::query()
                ->where('user_id', $buyer->id)
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja Anda masih kosong.',
                ]);
            }

            /** @var list<array{product: Product, quantity: int, unit_price: int}> $preparedItems */
            $preparedItems = [];
            $totalPrice = 0;

            foreach ($cartItems as $cartItem) {
                $product = Product::query()
                    ->whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product === null || ! $product->is_active) {
                    $productName = $product?->name ?? 'Pilihan';

                    throw ValidationException::withMessages([
                        'cart' => "Buah {$productName} saat ini sedang tidak aktif atau tidak tersedia. Silakan hapus dari keranjang terlebih dahulu.",
                    ]);
                }

                if ($product->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->name} tidak mencukupi (tersisa {$product->stock} buah, sedangkan di keranjang Anda {$cartItem->quantity} buah). Silakan sesuaikan jumlah di keranjang.",
                    ]);
                }

                $unitPrice = (int) $product->price;
                $quantity = (int) $cartItem->quantity;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                ];

                $totalPrice += $unitPrice * $quantity;
            }

            $order = Order::query()->create([
                'order_number' => Order::generateUniqueOrderNumber(),
                'user_id' => $buyer->id,
                'total_price' => $totalPrice,
                'status' => Order::STATUS_MENUNGGU,
                'shipping_phone' => trim($shippingPhone),
                'shipping_address' => trim($shippingAddress),
                'payment_method' => 'COD',
            ]);

            foreach ($preparedItems as $prepared) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $prepared['product']->id,
                    'quantity' => $prepared['quantity'],
                    'price' => $prepared['unit_price'],
                ]);

                $prepared['product']->decrement('stock', $prepared['quantity']);
            }

            Cart::query()->where('user_id', $buyer->id)->delete();

            $profileUpdates = [];

            if (blank($buyer->phone)) {
                $profileUpdates['phone'] = trim($shippingPhone);
            }

            if (blank($buyer->address)) {
                $profileUpdates['address'] = trim($shippingAddress);
            }

            if ($profileUpdates !== []) {
                $buyer->update($profileUpdates);
            }

            return $order;
        });
    }
}
