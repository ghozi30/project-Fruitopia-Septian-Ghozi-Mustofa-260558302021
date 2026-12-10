<?php

use App\Models\Product;
use Illuminate\Support\Facades\Storage;

test('halaman publik menyertakan meta description, font non-blocking, script livewire ter-minifikasi, dan header bfcache + keamanan', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSeeHtml('<meta name="description"')
        ->assertSeeHtml('media="print" onload="this.media=\'all\'"')
        ->assertSeeHtml('/livewire/livewire.min.js')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');

    expect((string) $response->headers->get('Cache-Control'))->not->toContain('no-store');
});

test('katalog menyajikan varian webp via tag picture dengan dimensi eksplisit dan aksesibilitas link unik', function () {
    Storage::fake('public');
    Storage::disk('public')->put('products/mangga-uji.jpg', 'jpg-bytes');
    Storage::disk('public')->put('products/mangga-uji.webp', 'webp-bytes');

    $product = Product::factory()->create([
        'name' => 'Mangga Uji Coba',
        'slug' => 'mangga-uji-coba',
        'image' => 'products/mangga-uji.jpg',
        'stock' => 10,
        'is_active' => true,
    ]);

    expect($product->webpUrl)->toEndWith('/storage/products/mangga-uji.webp');

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeHtml('type="image/webp"')
        ->assertSeeHtml('width="640"')
        ->assertSeeHtml('height="480"')
        ->assertSeeHtml('aria-label="Lihat foto Mangga Uji Coba"')
        ->assertSeeHtml('Lihat Detail<span class="sr-only"> Mangga Uji Coba</span>');
});
