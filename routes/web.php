<?php

use App\Livewire\Storefront\ProductCatalog;
use App\Livewire\Storefront\ProductDetail;
use Illuminate\Support\Facades\Cache;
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

    if ($cleanPath !== '' && $disk->exists($cleanPath)) {
        return $disk->response($cleanPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    if ($cleanPath !== '' && str_starts_with($cleanPath, 'products/upload-')) {
        $media = Cache::store('database')->get("uploaded_media:{$cleanPath}");

        if (is_array($media) && isset($media['data']) && is_string($media['data'])) {
            $binary = base64_decode($media['data'], true);

            if ($binary !== false) {
                return response($binary, 200, [
                    'Content-Type' => (string) ($media['mime'] ?? 'image/jpeg'),
                    'Cache-Control' => 'public, max-age=31536000, immutable',
                ]);
            }
        }
    }

    abort(404);
})->where('path', '.*')->name('storage.fallback');

require __DIR__.'/auth.php';
require __DIR__.'/user.php';
require __DIR__.'/admin.php';
