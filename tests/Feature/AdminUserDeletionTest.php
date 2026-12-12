<?php

use App\Livewire\Admin\UserManagement;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Livewire\Livewire;

test('admin hanya dapat menghapus permanen pembeli nonaktif beserta seluruh data aktivitasnya dan mengembalikan stok pesanan aktif', function () {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create(['is_active' => false]);
    $suspectBuyer = User::factory()->buyer()->create([
        'name' => 'Akun Mencurigakan',
        'email' => 'suspect@fruitopia.test',
        'is_active' => true,
    ]);
    $otherBuyer = User::factory()->buyer()->create(['name' => 'Pembeli Aman']);

    $product = Product::factory()->create([
        'name' => 'Mangga Test Hapus',
        'stock' => 10,
        'price' => 30000,
    ]);

    Cart::query()->create([
        'user_id' => $suspectBuyer->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Wishlist::query()->create([
        'user_id' => $suspectBuyer->id,
        'product_id' => $product->id,
    ]);

    $pendingOrder = Order::factory()->create([
        'user_id' => $suspectBuyer->id,
        'status' => Order::STATUS_MENUNGGU,
        'total_price' => 90000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $pendingOrder->id,
        'product_id' => $product->id,
        'quantity' => 3,
        'price' => 30000,
    ]);

    $completedOrder = Order::factory()->create([
        'user_id' => $suspectBuyer->id,
        'status' => Order::STATUS_SELESAI,
        'total_price' => 60000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $completedOrder->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => 30000,
    ]);

    Review::factory()->create([
        'user_id' => $suspectBuyer->id,
        'product_id' => $product->id,
        'order_id' => $completedOrder->id,
        'rating' => 1,
        'comment' => 'Spam ulasan mencurigakan.',
    ]);

    // Tidak bisa menghapus administrator ataupun akun pembeli yang masih aktif
    Livewire::actingAs($admin)
        ->test(UserManagement::class)
        ->call('deleteUser', $otherAdmin->id)
        ->assertHasErrors(['user'])
        ->call('deleteUser', $suspectBuyer->id)
        ->assertHasErrors(['user']);

    expect(User::query()->find($suspectBuyer->id))->not->toBeNull();

    // Nonaktifkan pembeli -> sekarang muncul tombol Hapus Permanen -> hapus permanen
    Livewire::actingAs($admin)
        ->test(UserManagement::class)
        ->call('toggleUserStatus', $suspectBuyer->id)
        ->assertSee('Hapus Permanen')
        ->call('deleteUser', $suspectBuyer->id)
        ->assertHasNoErrors();

    // Seluruh aktivitas pembeli terhapus bersih, stok dari pesanan menunggu (3) kembali, pembeli lain aman
    expect(User::query()->find($suspectBuyer->id))->toBeNull()
        ->and(Cart::query()->where('user_id', $suspectBuyer->id)->exists())->toBeFalse()
        ->and(Wishlist::query()->where('user_id', $suspectBuyer->id)->exists())->toBeFalse()
        ->and(Order::query()->where('user_id', $suspectBuyer->id)->exists())->toBeFalse()
        ->and(Review::query()->where('user_id', $suspectBuyer->id)->exists())->toBeFalse()
        ->and(OrderItem::query()->whereIn('order_id', [$pendingOrder->id, $completedOrder->id])->exists())->toBeFalse()
        ->and($product->fresh()?->stock)->toBe(13)
        ->and(User::query()->find($otherBuyer->id))->not->toBeNull();
});
