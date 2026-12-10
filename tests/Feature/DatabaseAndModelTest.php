<?php

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Database\Seeders\DatabaseSeeder;

test('seeders create expected users and products', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(3);

    $admin = User::where('email', 'admin@fruitopia.test')->first();
    expect($admin)->not->toBeNull()
        ->and($admin->isAdmin())->toBeTrue()
        ->and($admin->isBuyer())->toBeFalse()
        ->and($admin->is_active)->toBeTrue();

    $buyer1 = User::where('email', 'pembeli1@fruitopia.test')->first();
    expect($buyer1)->not->toBeNull()
        ->and($buyer1->isAdmin())->toBeFalse()
        ->and($buyer1->isBuyer())->toBeTrue()
        ->and($buyer1->phone)->not->toBeNull()
        ->and($buyer1->address)->not->toBeNull();

    $buyer2 = User::where('email', 'pembeli2@fruitopia.test')->first();
    expect($buyer2)->not->toBeNull()
        ->and($buyer2->isAdmin())->toBeFalse()
        ->and($buyer2->isBuyer())->toBeTrue();

    expect(Product::count())->toBe(12);

    $normalStockCount = Product::where('stock', '>=', 15)->where('stock', '<=', 50)->count();
    $lowStockCount = Product::where('stock', '>=', 2)->where('stock', '<=', 4)->count();
    $outOfStockCount = Product::where('stock', 0)->count();

    expect($normalStockCount)->toBe(9)
        ->and($lowStockCount)->toBe(2)
        ->and($outOfStockCount)->toBe(1);

    $seededImages = Product::query()->pluck('image');

    expect($seededImages->unique())->toHaveCount(12)
        ->and($seededImages->contains(Product::DEFAULT_IMAGE))->toBeFalse();

    Product::query()->each(function (Product $product): void {
        expect($product->hasCustomImage())->toBeFalse();
    });
});

test('user relationships and methods work properly', function () {
    $user = User::where('email', 'pembeli1@fruitopia.test')->first() ?? User::factory()->create();
    $product = Product::first() ?? Product::factory()->create();

    $cart = Cart::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $wishlist = Wishlist::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
    ]);

    $order = Order::create([
        'order_number' => 'INV-TEST-0001',
        'user_id' => $user->id,
        'total_price' => $product->price * 2,
        'status' => 'menunggu',
        'shipping_phone' => '08123456789',
        'shipping_address' => 'Test Address',
        'payment_method' => 'COD',
    ]);

    $orderItem = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => $product->price,
    ]);

    $review = Review::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Buah sangat segar dan lezat!',
    ]);

    expect($user->carts)->toHaveCount(1)
        ->and($user->carts->first()->id)->toBe($cart->id)
        ->and($user->wishlists)->toHaveCount(1)
        ->and($user->wishlists->first()->id)->toBe($wishlist->id)
        ->and($user->orders)->toHaveCount(1)
        ->and($user->orders->first()->id)->toBe($order->id)
        ->and($user->reviews)->toHaveCount(1)
        ->and($user->reviews->first()->id)->toBe($review->id);

    expect($product->carts)->toHaveCount(1)
        ->and($product->wishlists)->toHaveCount(1)
        ->and($product->orderItems)->toHaveCount(1)
        ->and($product->reviews)->toHaveCount(1)
        ->and($product->canBeDeletedPermanently())->toBeFalse();

    expect($cart->user->id)->toBe($user->id)
        ->and($cart->product->id)->toBe($product->id);

    expect($order->user->id)->toBe($user->id)
        ->and($order->orderItems)->toHaveCount(1)
        ->and($order->reviews)->toHaveCount(1);

    expect($orderItem->order->id)->toBe($order->id)
        ->and($orderItem->product->id)->toBe($product->id);

    expect($wishlist->user->id)->toBe($user->id)
        ->and($wishlist->product->id)->toBe($product->id);

    expect($review->user->id)->toBe($user->id)
        ->and($review->product->id)->toBe($product->id)
        ->and($review->order->id)->toBe($order->id);
});

test('product canBeDeletedPermanently returns true when no order items exist', function () {
    $unusedProduct = Product::create([
        'name' => 'Buah Uji Coba',
        'slug' => 'buah-uji-coba',
        'description' => 'Deskripsi uji coba',
        'price' => 10000,
        'stock' => 10,
        'image' => 'products/default-fruit.jpg',
        'is_active' => true,
    ]);

    expect($unusedProduct->canBeDeletedPermanently())->toBeTrue();
});
