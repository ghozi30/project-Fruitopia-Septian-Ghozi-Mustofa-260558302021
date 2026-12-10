<?php

use App\Livewire\Storefront\CartPage;
use App\Livewire\Storefront\OrderHistory;
use App\Livewire\Storefront\WishlistPage;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| User (Pembeli) Routes
|--------------------------------------------------------------------------
|
| Wishlist, keranjang, dan riwayat pesanan. Hanya bisa diakses oleh user
| dengan role buyer.
|
*/

Route::middleware(['auth', 'role:buyer'])->group(function () {
    Route::get('wishlist', WishlistPage::class)->name('wishlist.index');
    Route::get('cart', CartPage::class)->name('cart.index');
    Route::get('orders', OrderHistory::class)->name('orders.index');
    Route::get('orders/{order}', OrderHistory::class)->name('orders.show');
});
