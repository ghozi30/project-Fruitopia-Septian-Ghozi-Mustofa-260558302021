<?php

namespace App\Actions\Review;

use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubmitProductReview
{
    /**
     * Create a verified buyer review for a completed order item (strictly 1 review per product per order).
     *
     * @throws ValidationException
     */
    public function handle(User $buyer, int $orderId, int $productId, int $rating, ?string $comment = null): Review
    {
        abort_unless($buyer->isBuyer() && $buyer->is_active, 403, 'Akses ditolak. Hanya pembeli aktif yang dapat memberikan ulasan.');

        if ($rating < 1 || $rating > 5) {
            throw ValidationException::withMessages([
                'rating' => 'Rating bintang harus bernilai antara 1 sampai 5.',
            ]);
        }

        return DB::transaction(function () use ($buyer, $orderId, $productId, $rating, $comment): Review {
            $order = Order::query()
                ->lockForUpdate()
                ->findOrFail($orderId);

            if ($order->user_id !== $buyer->id) {
                abort(403, 'Akses ditolak. Anda tidak dapat mengulas pesanan milik orang lain.');
            }

            if ($order->status !== Order::STATUS_SELESAI) {
                throw ValidationException::withMessages([
                    'review' => 'Ulasan hanya dapat diberikan untuk pesanan yang sudah berstatus Selesai.',
                ]);
            }

            $hasProductInOrder = $order->orderItems()
                ->where('product_id', $productId)
                ->exists();

            if (! $hasProductInOrder) {
                throw ValidationException::withMessages([
                    'review' => 'Produk ini tidak ditemukan di dalam rincian pesanan tersebut.',
                ]);
            }

            $alreadyReviewed = Review::query()
                ->where('order_id', $order->id)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->exists();

            if ($alreadyReviewed) {
                throw ValidationException::withMessages([
                    'review' => 'Anda sudah memberikan ulasan untuk produk ini pada pesanan tersebut.',
                ]);
            }

            $cleanComment = filled($comment) ? trim($comment) : null;

            return Review::query()->create([
                'user_id' => $buyer->id,
                'product_id' => $productId,
                'order_id' => $order->id,
                'rating' => $rating,
                'comment' => $cleanComment,
            ]);
        });
    }
}
