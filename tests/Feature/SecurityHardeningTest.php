<?php

use App\Livewire\Storefront\CartPage;
use App\Livewire\Storefront\FruitAiAssistant;
use App\Livewire\Storefront\OrderHistory;
use App\Livewire\Storefront\ProductCatalog;
use App\Livewire\Storefront\WishlistPage;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('deactivated buyer cannot add to cart or toggle wishlist from public catalog', function () {
    $inactiveBuyer = User::factory()->buyer()->inactive()->create();
    $product = Product::factory()->create(['stock' => 10, 'is_active' => true]);

    Livewire::actingAs($inactiveBuyer)
        ->test(ProductCatalog::class)
        ->call('addToCart', $product->id)
        ->assertHasErrors('cart');

    expect($inactiveBuyer->carts()->count())->toBe(0);

    Livewire::actingAs($inactiveBuyer)
        ->test(ProductCatalog::class)
        ->call('toggleWishlist', $product->id)
        ->assertHasErrors('wishlist');

    expect($inactiveBuyer->wishlists()->count())->toBe(0);
});

test('deactivated buyer receives 403 on protected buyer livewire components', function () {
    $inactiveBuyer = User::factory()->buyer()->inactive()->create();

    Livewire::actingAs($inactiveBuyer)
        ->test(CartPage::class)
        ->assertForbidden();

    Livewire::actingAs($inactiveBuyer)
        ->test(WishlistPage::class)
        ->assertForbidden();

    Livewire::actingAs($inactiveBuyer)
        ->test(OrderHistory::class)
        ->assertForbidden();
});

test('user model prevents mass assignment of privileged columns', function () {
    $user = User::query()->create([
        'name' => 'Pembeli Biasa',
        'email' => 'biasa@fruitopia.test',
        'password' => 'password123',
        'role' => 'admin',
        'is_active' => false,
    ]);

    $user->refresh();

    expect($user->role)->toBe('buyer')
        ->and($user->is_active)->toBeTrue();
});

test('fruit ai assistant enforces rate limiting after 12 requests per minute', function () {
    config()->set('services.gemini.api_key', '');
    RateLimiter::clear('fruit-ai:ip:127.0.0.1');

    $component = Livewire::test(FruitAiAssistant::class);

    for ($i = 1; $i <= 12; $i++) {
        $component
            ->set('question', "Tips simpan apel ke-{$i}")
            ->call('sendMessage')
            ->assertHasNoErrors('question');
    }

    $component
        ->set('question', 'Pertanyaan ke-13 harus dibatasi')
        ->call('sendMessage')
        ->assertHasErrors('question');
});

test('web responses include csp and permissions policy security headers', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

    expect($response->headers->get('Content-Security-Policy'))->toContain("frame-ancestors 'self'");
});
