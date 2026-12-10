<?php

namespace App\Actions\Wishlist;

use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ToggleWishlist
{
    /**
     * Toggle a product in a buyer's wishlist (add when absent, remove when present).
     *
     * @return array{added: bool, product: Product}
     *
     * @throws ValidationException
     */
    public function handle(User $user, int $productId): array
    {
        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'wishlist' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi Admin.',
            ]);
        }

        if ($user->isAdmin()) {
            throw ValidationException::withMessages([
                'wishlist' => 'Akun Admin tidak digunakan untuk menyimpan daftar favorit.',
            ]);
        }

        return DB::transaction(function () use ($user, $productId): array {
            $existing = Wishlist::query()
                ->where('user_id', $user->id)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if ($existing !== null) {
                $product = Product::query()->find($productId);
                $existing->delete();

                if ($product === null) {
                    throw ValidationException::withMessages([
                        'wishlist' => 'Item favorit telah dihapus.',
                    ]);
                }

                return [
                    'added' => false,
                    'product' => $product,
                ];
            }

            $product = Product::query()
                ->active()
                ->find($productId);

            if ($product === null) {
                throw ValidationException::withMessages([
                    'wishlist' => 'Produk ini sedang tidak tersedia di katalog.',
                ]);
            }

            Wishlist::query()->create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);

            return [
                'added' => true,
                'product' => $product,
            ];
        });
    }
}
