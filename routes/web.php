<?php

use App\Livewire\Storefront\ProductCatalog;
use App\Livewire\Storefront\ProductDetail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
|
| Halaman yang bisa dibuka siapa saja tanpa login.
|
*/

Route::get('/', ProductCatalog::class)->name('home');
Route::get('products/{slug}', ProductDetail::class)->name('products.show');
Route::redirect('checkout', 'cart')->name('checkout');

// Fallback untuk menyajikan file media publik saat symlink public/storage tidak tersedia (mis. lingkungan serverless).
Route::get('storage/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace('..', '', $path), '/');
    $disk = Storage::disk('public');

    if ($cleanPath === '' || ! $disk->exists($cleanPath)) {
        abort(404);
    }

    return $disk->response($cleanPath, null, [
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('path', '.*')->name('storage.fallback');

require __DIR__.'/auth.php';
require __DIR__.'/user.php';
require __DIR__.'/admin.php';
