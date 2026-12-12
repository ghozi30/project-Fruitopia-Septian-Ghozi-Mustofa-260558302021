<?php

use App\Livewire\Admin\UserManagement;
use App\Livewire\Storefront\NavbarWishlistBadge;
use App\Livewire\Storefront\OrderHistory;
use App\Livewire\Storefront\ProductCatalog;
use App\Livewire\Storefront\ProductDetail;
use App\Livewire\Storefront\WishlistPage;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Livewire\Livewire;
use Livewire\Volt\Volt;

test('buyer berhasil menambahkan produk ke wishlist menghapusnya dengan toggle dan melihat daftarnya di halaman wishlist sedangkan guest diarahkan ke login', function () {
    $buyer = User::factory()->buyer()->create();
    $admin = User::factory()->admin()->create();

    $apple = Product::factory()->create([
        'name' => 'Apel Envy Premium',
        'slug' => 'apel-envy-premium',
        'price' => 48000,
        'stock' => 15,
        'is_active' => true,
    ]);

    $mango = Product::factory()->create([
        'name' => 'Mangga Gedong Gincu',
        'slug' => 'mangga-gedong-gincu',
        'price' => 35000,
        'stock' => 10,
        'is_active' => true,
    ]);

    // Proteksi route /wishlist untuk guest dan admin
    $this->get(route('wishlist.index'))->assertRedirect(route('login'));
    $this->actingAs($admin)->get(route('wishlist.index'))->assertForbidden();

    // Guest menekan tombol hati di katalog & detail produk diarahkan ke /login
    auth()->logout();

    Livewire::test(ProductCatalog::class)
        ->call('toggleWishlist', $apple->id)
        ->assertRedirect(route('login', absolute: false));

    Livewire::test(ProductDetail::class, ['slug' => $mango->slug])
        ->call('toggleWishlist')
        ->assertRedirect(route('login', absolute: false));

    expect(Wishlist::count())->toBe(0);

    // Buyer menambahkan Apel dari Katalog & Mangga dari Halaman Detail
    Livewire::actingAs($buyer)
        ->test(ProductCatalog::class)
        ->call('toggleWishlist', $apple->id)
        ->assertDispatched('wishlist-updated')
        ->assertSee('ditambahkan ke daftar favorit');

    Livewire::actingAs($buyer)
        ->test(ProductDetail::class, ['slug' => $mango->slug])
        ->call('toggleWishlist')
        ->assertDispatched('wishlist-updated')
        ->assertSee('Tersimpan di Favorit');

    $this->assertDatabaseHas('wishlists', [
        'user_id' => $buyer->id,
        'product_id' => $apple->id,
    ]);
    $this->assertDatabaseHas('wishlists', [
        'user_id' => $buyer->id,
        'product_id' => $mango->id,
    ]);

    // Badge wishlist di navbar menghitung akurat 2 item favorit
    Livewire::actingAs($buyer)
        ->test(NavbarWishlistBadge::class)
        ->assertSet('wishlistCount', 2)
        ->assertSee('2');

    // Halaman /wishlist menampilkan kedua buah favorit dan mendukung aksi + Keranjang serta Hapus
    $this->actingAs($buyer)
        ->get(route('wishlist.index'))
        ->assertOk()
        ->assertSeeLivewire(WishlistPage::class)
        ->assertSee('Apel Envy Premium')
        ->assertSee('Rp 48.000')
        ->assertSee('Mangga Gedong Gincu')
        ->assertSee('Rp 35.000');

    Livewire::actingAs($buyer)
        ->test(WishlistPage::class)
        ->call('addToCart', $apple->id)
        ->assertDispatched('cart-updated')
        ->call('removeFromWishlist', $mango->id)
        ->assertDispatched('wishlist-updated')
        ->assertSee('Mangga Gedong Gincu dihapus dari daftar favorit.')
        ->call('dismissFeedback')
        ->assertDontSee('Mangga Gedong Gincu')
        ->assertDontSee('Rp 35.000');

    $this->assertDatabaseHas('carts', [
        'user_id' => $buyer->id,
        'product_id' => $apple->id,
        'quantity' => 1,
    ]);
    $this->assertDatabaseMissing('wishlists', [
        'user_id' => $buyer->id,
        'product_id' => $mango->id,
    ]);

    // Toggle ulang pada produk yang sudah ada di wishlist akan menghapusnya
    Livewire::actingAs($buyer)
        ->test(ProductCatalog::class)
        ->call('toggleWishlist', $apple->id)
        ->assertDispatched('wishlist-updated')
        ->assertSee('dihapus dari daftar favorit');

    $this->assertDatabaseMissing('wishlists', [
        'user_id' => $buyer->id,
        'product_id' => $apple->id,
    ]);
});

test('buyer berhasil memberikan rating 1 sampai 5 dan ulasan pada pesanan selesai serta rata-rata bintang tampil akurat di katalog dan detail produk', function () {
    $buyer1 = User::factory()->buyer()->create(['name' => 'Rina Permata']);
    $buyer2 = User::factory()->buyer()->create(['name' => 'Andi Pratama']);

    $strawberry = Product::factory()->create([
        'name' => 'Stroberi Lembang Manis',
        'slug' => 'stroberi-lembang-manis',
        'price' => 42000,
        'stock' => 20,
        'is_active' => true,
    ]);

    $completedOrder1 = Order::factory()->selesai()->create(['user_id' => $buyer1->id]);
    OrderItem::factory()->create([
        'order_id' => $completedOrder1->id,
        'product_id' => $strawberry->id,
        'quantity' => 2,
        'price' => 42000,
    ]);

    $completedOrder2 = Order::factory()->selesai()->create(['user_id' => $buyer2->id]);
    OrderItem::factory()->create([
        'order_id' => $completedOrder2->id,
        'product_id' => $strawberry->id,
        'quantity' => 1,
        'price' => 42000,
    ]);

    // Buyer 1 membuka modal ulasan dari halaman Riwayat Pesanan dan memberi rating 5 + komentar
    Livewire::actingAs($buyer1)
        ->test(OrderHistory::class)
        ->assertSee('Beri Ulasan')
        ->call('openReviewModal', $completedOrder1->id, $strawberry->id)
        ->assertSet('showReviewModal', true)
        ->call('setRating', 5)
        ->set('comment', 'Stroberinya sangat segar, merah merona, dan manis!')
        ->call('submitReview')
        ->assertHasNoErrors()
        ->assertSet('showReviewModal', false)
        ->assertSee('Sudah Diulas')
        ->assertSee('Stroberinya sangat segar, merah merona, dan manis!');

    // Buyer 2 memberi rating 4 tanpa komentar (nullable)
    Livewire::actingAs($buyer2)
        ->test(OrderHistory::class)
        ->call('openReviewModal', $completedOrder2->id, $strawberry->id)
        ->call('setRating', 4)
        ->set('comment', '')
        ->call('submitReview')
        ->assertHasNoErrors()
        ->assertSee('Sudah Diulas');

    $this->assertDatabaseHas('reviews', [
        'user_id' => $buyer1->id,
        'order_id' => $completedOrder1->id,
        'product_id' => $strawberry->id,
        'rating' => 5,
        'comment' => 'Stroberinya sangat segar, merah merona, dan manis!',
    ]);
    $this->assertDatabaseHas('reviews', [
        'user_id' => $buyer2->id,
        'order_id' => $completedOrder2->id,
        'product_id' => $strawberry->id,
        'rating' => 4,
        'comment' => null,
    ]);

    // Rata-rata rating (5 + 4) / 2 = 4.5 dan jumlah 2 ulasan tampil akurat di Katalog & Detail Produk
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('4.5')
        ->assertSee('(2)');

    $this->get(route('products.show', $strawberry->slug))
        ->assertOk()
        ->assertSee('4.5 / 5.0')
        ->assertSee('(2 ulasan)')
        ->assertSee('Rina Permata')
        ->assertSee('Stroberinya sangat segar, merah merona, dan manis!');
});

test('modal ulasan menampilkan perbedaan visual tegas antara bintang kuning aktif dan bintang abu-abu nonaktif untuk rating 1 3 dan 5', function () {
    $buyer = User::factory()->buyer()->create();
    $mango = Product::factory()->create([
        'name' => 'Mangga Harum Manis',
        'slug' => 'mangga-harum-manis',
        'price' => 28000,
        'stock' => 20,
        'is_active' => true,
    ]);

    $completedOrder = Order::factory()->selesai()->create(['user_id' => $buyer->id]);
    OrderItem::factory()->create([
        'order_id' => $completedOrder->id,
        'product_id' => $mango->id,
        'quantity' => 1,
        'price' => 28000,
    ]);

    $component = Livewire::actingAs($buyer)
        ->test(OrderHistory::class)
        ->call('openReviewModal', $completedOrder->id, $mango->id)
        ->assertSet('showReviewModal', true)
        ->assertSee('5 / 5');

    expect(substr_count($component->html(), 'text-amber-400 fill-amber-400'))->toBe(5)
        ->and(substr_count($component->html(), 'text-slate-300 fill-slate-200'))->toBe(0);

    $component->call('setRating', 3)->assertSee('3 / 5');

    expect(substr_count($component->html(), 'text-amber-400 fill-amber-400'))->toBe(3)
        ->and(substr_count($component->html(), 'text-slate-300 fill-slate-200'))->toBe(2);

    $component->call('setRating', 1)->assertSee('1 / 5');

    expect(substr_count($component->html(), 'text-amber-400 fill-amber-400'))->toBe(1)
        ->and(substr_count($component->html(), 'text-slate-300 fill-slate-200'))->toBe(4);
});

test('sistem menolak ulasan jika pesanan masih berstatus menunggu diproses dikirim atau dibatalkan', function (string $nonCompletedStatus) {
    $buyer = User::factory()->buyer()->create();
    $product = Product::factory()->create(['is_active' => true]);

    $order = Order::factory()->create([
        'user_id' => $buyer->id,
        'status' => $nonCompletedStatus,
    ]);

    OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
    ]);

    // Tombol Beri Ulasan tidak muncul dan percobaan buka modal / submit langsung ditolak
    Livewire::actingAs($buyer)
        ->test(OrderHistory::class)
        ->assertDontSee('Beri Ulasan')
        ->call('openReviewModal', $order->id, $product->id)
        ->assertSet('showReviewModal', false)
        ->assertHasErrors(['review'])
        ->set('reviewOrderId', $order->id)
        ->set('reviewProductId', $product->id)
        ->set('rating', 5)
        ->set('comment', 'Mencoba ulas sebelum selesai')
        ->call('submitReview')
        ->assertHasErrors(['review']);

    expect(Review::count())->toBe(0);
})->with([
    Order::STATUS_MENUNGGU,
    Order::STATUS_DIPROSES,
    Order::STATUS_DIKIRIM,
    Order::STATUS_DIBATALKAN,
]);

test('sistem menolak duplikasi ulasan untuk produk dan pesanan yang sama serta menolak dengan 403 jika mengulas pesanan milik buyer lain', function () {
    $ownerBuyer = User::factory()->buyer()->create();
    $otherBuyer = User::factory()->buyer()->create();
    $product = Product::factory()->create(['is_active' => true]);

    $completedOrder = Order::factory()->selesai()->create([
        'user_id' => $ownerBuyer->id,
    ]);

    OrderItem::factory()->create([
        'order_id' => $completedOrder->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => $product->price,
    ]);

    // 1. Buyer lain mencoba membuka modal atau mengirim ulasan untuk pesanan milik ownerBuyer -> 403 Forbidden
    Livewire::actingAs($otherBuyer)
        ->test(OrderHistory::class)
        ->call('openReviewModal', $completedOrder->id, $product->id)
        ->assertForbidden();

    Livewire::actingAs($otherBuyer)
        ->test(OrderHistory::class)
        ->set('reviewOrderId', $completedOrder->id)
        ->set('reviewProductId', $product->id)
        ->set('rating', 5)
        ->set('comment', 'Bajak ulasan orang lain')
        ->call('submitReview')
        ->assertForbidden();

    expect(Review::count())->toBe(0);

    // 2. Pemilik sah memberikan ulasan pertama -> Berhasil
    Livewire::actingAs($ownerBuyer)
        ->test(OrderHistory::class)
        ->call('openReviewModal', $completedOrder->id, $product->id)
        ->set('rating', 5)
        ->set('comment', 'Ulasan pertama yang sah.')
        ->call('submitReview')
        ->assertHasNoErrors();

    expect(Review::count())->toBe(1);

    // 3. Pemilik mencoba mengirim ulasan kedua untuk produk & nomor pesanan yang sama -> Ditolak!
    Livewire::actingAs($ownerBuyer)
        ->test(OrderHistory::class)
        ->call('openReviewModal', $completedOrder->id, $product->id)
        ->assertSet('showReviewModal', false)
        ->assertHasErrors(['review'])
        ->set('reviewOrderId', $completedOrder->id)
        ->set('reviewProductId', $product->id)
        ->set('rating', 3)
        ->set('comment', 'Ulasan duplikat tidak boleh masuk.')
        ->call('submitReview')
        ->assertHasErrors(['review']);

    expect(Review::count())->toBe(1);
    expect(Review::first()?->comment)->toBe('Ulasan pertama yang sah.');
});

test('admin berhasil melihat daftar pembeli beserta jumlah pesanan dan total belanja selesai serta menonaktifkan dan mengaktifkan kembali akun pembeli', function () {
    $admin = User::factory()->admin()->create([
        'name' => 'Admin Utama',
        'email' => 'admin.utama@fruitopia.test',
    ]);

    $otherAdmin = User::factory()->admin()->create([
        'name' => 'Admin Kedua',
        'email' => 'admin.kedua@fruitopia.test',
    ]);

    $buyer1 = User::factory()->buyer()->create([
        'name' => 'Dewi Lestari',
        'email' => 'dewi@fruitopia.test',
        'password' => bcrypt('password123'),
        'is_active' => true,
    ]);

    $buyer2 = User::factory()->buyer()->create([
        'name' => 'Bambang Pamungkas',
        'email' => 'bambang@fruitopia.test',
        'is_active' => true,
    ]);

    // Dewi memiliki 2 pesanan (1 selesai Rp 95.000, 1 menunggu Rp 50.000) -> orders_count = 2, total_spent = Rp 95.000
    Order::factory()->selesai()->create([
        'user_id' => $buyer1->id,
        'total_price' => 95000,
    ]);
    Order::factory()->menunggu()->create([
        'user_id' => $buyer1->id,
        'total_price' => 50000,
    ]);

    // Proteksi halaman /admin/users terhadap guest dan buyer
    $this->get(route('admin.users'))->assertRedirect(route('login'));
    $this->actingAs($buyer1)->get(route('admin.users'))->assertForbidden();

    // Admin mengakses /admin/users dan melihat data pesanan serta belanja selesai secara akurat
    $this->actingAs($admin)
        ->get(route('admin.users'))
        ->assertOk()
        ->assertSeeLivewire(UserManagement::class)
        ->assertSee('Dewi Lestari')
        ->assertSee('dewi@fruitopia.test')
        ->assertSee('2 Pesanan')
        ->assertSee('Rp 95.000')
        ->assertSee('Bambang Pamungkas')
        ->assertDontSee('admin.kedua@fruitopia.test');

    // Pencarian real-time & proteksi agar Admin tidak tampil di tabel buyer serta tidak bisa menonaktifkan akun Admin sendiri
    $management = Livewire::actingAs($admin)
        ->test(UserManagement::class)
        ->assertDontSee('admin.utama@fruitopia.test')
        ->assertDontSee('admin.kedua@fruitopia.test')
        ->set('search', 'Dewi')
        ->assertSee('Dewi Lestari')
        ->assertDontSee('Bambang Pamungkas')
        ->call('resetFilters')
        ->call('toggleUserStatus', $admin->id)
        ->assertHasErrors(['user'])
        ->call('toggleUserStatus', $otherAdmin->id)
        ->assertHasErrors(['user']);

    expect($admin->fresh()?->is_active)->toBeTrue();
    expect($otherAdmin->fresh()?->is_active)->toBeTrue();

    // Admin menonaktifkan akun Dewi -> is_active menjadi false
    $management
        ->call('toggleUserStatus', $buyer1->id)
        ->assertHasNoErrors()
        ->set('statusFilter', 'inactive')
        ->assertSee('Dewi Lestari')
        ->assertDontSee('Bambang Pamungkas');

    expect($buyer1->fresh()?->is_active)->toBeFalse();

    // Pembeli yang dinonaktifkan otomatis ditolak oleh middleware & login form
    $this->actingAs($buyer1->fresh())
        ->get(route('wishlist.index'))
        ->assertRedirect(route('login'));

    $this->assertGuest();

    Volt::test('pages.auth.login')
        ->set('form.email', 'dewi@fruitopia.test')
        ->set('form.password', 'password123')
        ->call('login')
        ->assertHasErrors(['form.email']);

    // Admin mengaktifkan kembali akun Dewi -> is_active kembali true dan akses pulih
    Livewire::actingAs($admin)
        ->test(UserManagement::class)
        ->call('toggleUserStatus', $buyer1->id)
        ->assertHasNoErrors();

    expect($buyer1->fresh()?->is_active)->toBeTrue();

    $this->actingAs($buyer1->fresh())
        ->get(route('wishlist.index'))
        ->assertOk();
});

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
