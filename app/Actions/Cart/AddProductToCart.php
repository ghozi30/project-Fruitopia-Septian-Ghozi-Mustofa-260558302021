<?php

namespace App\Actions\Cart;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AddProductToCart
{
    /**
     * Add a product to a buyer's shopping cart while enforcing role and stock rules.
     *
     * @throws ValidationException
     */
    public function handle(User $user, int $productId, int $quantity = 1): Cart
    {
        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'cart' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi Admin.',
            ]);
        }

        if ($user->isAdmin()) {
            throw ValidationException::withMessages([
                'cart' => 'Akun Admin tidak digunakan untuk berbelanja.',
            ]);
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah pembelian minimal adalah 1 buah.',
            ]);
        }

        return DB::transaction(function () use ($user, $productId, $quantity): Cart {
            $product = Product::query()
                ->active()
                ->lockForUpdate()
                ->find($productId);

            if ($product === null) {
                throw ValidationException::withMessages([
                    'quantity' => 'Produk ini sedang tidak tersedia di katalog.',
                ]);
            }

            if ($product->stock <= 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Maaf, stok {$product->name} saat ini sedang habis.",
                ]);
            }

            $cartItem = Cart::query()
                ->where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $existingQuantity = $cartItem?->quantity ?? 0;
            $newTotalQuantity = $existingQuantity + $quantity;

            if ($newTotalQuantity > $product->stock) {
                $unit = $product->unitLabel();
                $message = $existingQuantity > 0
                    ? "Jumlah melebihi stok tersedia ({$product->stock} {$unit}). Anda sudah memiliki {$existingQuantity} {$unit} di keranjang."
                    : "Jumlah melebihi stok tersedia. Sisa stok {$product->name} saat ini hanya {$product->stock} {$unit}.";

                throw ValidationException::withMessages([
                    'quantity' => $message,
                ]);
            }

            if ($cartItem !== null) {
                $cartItem->update([
                    'quantity' => $newTotalQuantity,
                ]);

                return $cartItem;
            }

            return Cart::query()->create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        });
    }
}
