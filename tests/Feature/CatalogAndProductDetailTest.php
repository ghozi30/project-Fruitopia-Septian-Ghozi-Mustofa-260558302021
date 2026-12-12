<?php

use App\Livewire\Storefront\NavbarCartBadge;
use App\Livewire\Storefront\ProductCatalog;
use App\Livewire\Storefront\ProductDetail;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Livewire\Livewire;

test('guest berhasil membuka katalog publik dan hanya melihat produk yang berstatus aktif', function () {
    $activeProduct = Product::factory()->create([
        'name' => 'Apel Fuji Manis',
        'slug' => 'apel-fuji-manis',
        'price' => 38000,
        'stock' => 20,
        'is_active' => true,
    ]);

    $inactiveProduct = Product::factory()->create([
        'name' => 'Buah Arsip Nonaktif',
        'slug' => 'buah-arsip-nonaktif',
        'price' => 25000,
        'stock' => 15,
        'is_active' => false,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeLivewire(ProductCatalog::class)
        ->assertDontSeeLivewire(NavbarCartBadge::class)
        ->assertDontSee('Menu akun')
        ->assertSee('Masuk')
        ->assertSee('Daftar')
        ->assertSee($activeProduct->name)
        ->assertSee('Rp 38.000')
        ->assertDontSee($inactiveProduct->name);
});

test('produk dengan stok nol menampilkan label Habis pada katalog dan tombol Stok Habis pada halaman detail', function () {
    $soldOutProduct = Product::factory()->create([
        'name' => 'Kiwi Zespri Import',
        'slug' => 'kiwi-zespri-import',
        'price' => 58000,
        'stock' => 0,
        'is_active' => true,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Kiwi Zespri Import')
        ->assertSee('Habis');

    $this->get(route('products.show', $soldOutProduct->slug))
        ->assertOk()
        ->assertSee('Kiwi Zespri Import')
        ->assertSee('Habis')
        ->assertSee('Stok Habis');
});

test('fitur pencarian nama buah pengurutan harga dan filter stok tersedia bekerja akurat', function () {
    Product::factory()->create([
        'name' => 'Mangga Harum Manis',
        'slug' => 'mangga-harum-manis',
        'price' => 28000,
        'stock' => 12,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Durian Monthong Kupas',
        'slug' => 'durian-monthong-kupas',
        'price' => 120000,
        'stock' => 6,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Pisang Cavendish',
        'slug' => 'pisang-cavendish',
        'price' => 18000,
        'stock' => 0,
        'is_active' => true,
    ]);

    Livewire::test(ProductCatalog::class)
        // Pencarian instan berdasarkan nama buah
        ->set('search', 'Mangga')
        ->assertSee('Mangga Harum Manis')
        ->assertDontSee('Durian Monthong Kupas')
        ->assertDontSee('Pisang Cavendish')
        // Reset filter mengembalikan semua produk aktif
        ->call('resetFilters')
        ->assertSet('search', '')
        ->assertSee('Durian Monthong Kupas')
        ->assertSee('Pisang Cavendish')
        // Urutkan harga rendah ke tinggi
        ->set('sortBy', 'price_asc')
        ->assertSeeInOrder(['Pisang Cavendish', 'Mangga Harum Manis', 'Durian Monthong Kupas'])
        // Urutkan harga tinggi ke rendah
        ->set('sortBy', 'price_desc')
        ->assertSeeInOrder(['Durian Monthong Kupas', 'Mangga Harum Manis', 'Pisang Cavendish'])
        // Filter hanya stok tersedia (stock > 0)
        ->set('onlyAvailable', true)
        ->assertSee('Durian Monthong Kupas')
        ->assertSee('Mangga Harum Manis')
        ->assertDontSee('Pisang Cavendish');
});

test('halaman detail produk menampilkan informasi lengkap beserta ulasan pembeli dan mengembalikan 404 untuk produk nonaktif', function () {
    $reviewer = User::factory()->buyer()->create(['name' => 'Siti Rahma']);

    $activeProduct = Product::factory()->create([
        'name' => 'Stroberi Ciwidey Segar',
        'slug' => 'stroberi-ciwidey-segar',
        'description' => 'Stroberi petik pagi manis asam segar kaya vitamin C.',
        'price' => 45000,
        'stock' => 14,
        'unit' => 'pack',
        'is_active' => true,
    ]);

    $order = Order::factory()->create([
        'user_id' => $reviewer->id,
        'status' => 'selesai',
    ]);

    Review::factory()->create([
        'user_id' => $reviewer->id,
        'product_id' => $activeProduct->id,
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Buahnya sangat segar dan manis sekali!',
    ]);

    $inactiveProduct = Product::factory()->create([
        'name' => 'Alpukat Nonaktif',
        'slug' => 'alpukat-nonaktif',
        'is_active' => false,
    ]);

    $this->get(route('products.show', $activeProduct->slug))
        ->assertOk()
        ->assertSeeLivewire(ProductDetail::class)
        ->assertSee('Stroberi Ciwidey Segar')
        ->assertSee('Rp 45.000')
        ->assertSee('Tersedia: 14 pack')
        ->assertSee('/ pack')
        ->assertSee('Stroberi petik pagi manis asam segar kaya vitamin C.')
        ->assertSee('Siti Rahma')
        ->assertSee('Buahnya sangat segar dan manis sekali!');

    $this->get(route('products.show', $inactiveProduct->slug))
        ->assertNotFound();

    $this->get(route('products.show', 'slug-tidak-ditemukan'))
        ->assertNotFound();
});

test('guest yang menekan tombol tambah ke keranjang diarahkan ke halaman login', function () {
    $product = Product::factory()->create([
        'name' => 'Jeruk Ponkam',
        'slug' => 'jeruk-ponkam',
        'stock' => 10,
        'is_active' => true,
    ]);

    Livewire::test(ProductDetail::class, ['slug' => $product->slug])
        ->call('addToCart')
        ->assertRedirect(route('login', absolute: false));

    Livewire::test(ProductCatalog::class)
        ->call('addToCart', $product->id)
        ->assertRedirect(route('login', absolute: false));

    expect(Cart::query()->count())->toBe(0);
});

test('buyer berhasil menambahkan produk ke keranjang dan penambahan produk yang sama hanya menambah quantity pada baris yang sama serta mengupdate badge navbar', function () {
    $buyer = User::factory()->buyer()->create();
    $product = Product::factory()->create([
        'name' => 'Anggur Red Globe',
        'slug' => 'anggur-red-globe',
        'price' => 65000,
        'stock' => 10,
        'is_active' => true,
    ]);

    // Penambahan pertama (2 buah dari halaman detail)
    Livewire::actingAs($buyer)
        ->test(ProductDetail::class, ['slug' => $product->slug])
        ->set('quantity', 2)
        ->call('addToCart')
        ->assertHasNoErrors()
        ->assertDispatched('cart-updated')
        ->assertSee('Berhasil ditambahkan ke keranjang!');

    expect(Cart::query()->where('user_id', $buyer->id)->count())->toBe(1);

    $this->assertDatabaseHas('carts', [
        'user_id' => $buyer->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    // Penambahan kedua pada buah yang sama (+3 buah lagi -> menjadi 5 pada baris yang sama)
    Livewire::actingAs($buyer)
        ->test(ProductDetail::class, ['slug' => $product->slug])
        ->set('quantity', 3)
        ->call('addToCart')
        ->assertHasNoErrors()
        ->assertDispatched('cart-updated');

    expect(Cart::query()->where('user_id', $buyer->id)->count())->toBe(1);

    $this->assertDatabaseHas('carts', [
        'user_id' => $buyer->id,
        'product_id' => $product->id,
        'quantity' => 5,
    ]);

    // Verifikasi indikator badge keranjang di Navbar sinkron menghitung total item milik buyer
    Livewire::actingAs($buyer)
        ->test(NavbarCartBadge::class)
        ->assertSet('cartCount', 5)
        ->assertSee('5');
});

test('buyer ditolak dengan pesan error ramah jika mencoba menambahkan jumlah yang melebihi sisa stok produk dan admin tidak dapat berbelanja', function () {
    $buyer = User::factory()->buyer()->create();
    $admin = User::factory()->admin()->create();

    $product = Product::factory()->create([
        'name' => 'Melon Golden',
        'slug' => 'melon-golden',
        'stock' => 4,
        'is_active' => true,
    ]);

    // 1. Langsung meminta jumlah melebihi stok (6 > 4)
    Livewire::actingAs($buyer)
        ->test(ProductDetail::class, ['slug' => $product->slug])
        ->set('quantity', 6)
        ->call('addToCart')
        ->assertHasErrors(['quantity'])
        ->assertSee('melebihi stok tersedia');

    expect(Cart::query()->where('user_id', $buyer->id)->count())->toBe(0);

    // 2. Masukkan 3 buah (valid), lalu tambah 2 buah lagi sehingga total (3 + 2 = 5 > 4) ditolak
    Livewire::actingAs($buyer)
        ->test(ProductDetail::class, ['slug' => $product->slug])
        ->set('quantity', 3)
        ->call('addToCart')
        ->assertHasNoErrors();

    Livewire::actingAs($buyer)
        ->test(ProductDetail::class, ['slug' => $product->slug])
        ->set('quantity', 2)
        ->call('addToCart')
        ->assertHasErrors(['quantity'])
        ->assertSee('melebihi stok tersedia');

    $this->assertDatabaseHas('carts', [
        'user_id' => $buyer->id,
        'product_id' => $product->id,
        'quantity' => 3,
    ]);

    // 3. Akun Admin ditolak untuk berbelanja
    Livewire::actingAs($admin)
        ->test(ProductDetail::class, ['slug' => $product->slug])
        ->call('addToCart')
        ->assertSee('Akun Admin tidak digunakan untuk berbelanja.');

    expect(Cart::query()->where('user_id', $admin->id)->count())->toBe(0);
});

test('katalog menampilkan label Pencarian Cepat serta navbar menampilkan tombol Profil dengan nama singkat saat user login', function () {
    $buyer = User::factory()->buyer()->create([
        'name' => 'Nadia Kusuma Wardani',
    ]);

    Product::factory()->create([
        'name' => 'Buah Naga Merah',
        'slug' => 'buah-naga-merah',
        'price' => 26000,
        'stock' => 10,
        'is_active' => true,
    ]);

    $this->actingAs($buyer)
        ->get(route('home'))
        ->assertOk()
        ->assertSee('Pencarian Cepat:')
        ->assertSee('Semua')
        ->assertDontSee('Kategori Populer')
        ->assertSee('Profil • Nadia');
});

test('showcase buah terlaris hanya menampilkan produk dengan transaksi selesai dan tidak menampilkan buah baru yang belum pernah terjual', function () {
    $buyer = User::factory()->buyer()->create();

    $mango = Product::factory()->create([
        'name' => 'Mangga Harum Manis',
        'slug' => 'mangga-harum-manis',
        'price' => 28000,
        'stock' => 5,
        'is_active' => true,
    ]);

    $kiwi = Product::factory()->create([
        'name' => 'Kiwi Zespri',
        'slug' => 'kiwi-zespri',
        'price' => 58000,
        'stock' => 4,
        'is_active' => true,
    ]);

    $newUnboughtFruit = Product::factory()->create([
        'name' => 'Leci Merah Baru',
        'slug' => 'leci-merah-baru',
        'price' => 30000,
        'stock' => 99,
        'is_active' => true,
    ]);

    $completedOrder = Order::factory()->selesai()->create([
        'user_id' => $buyer->id,
        'created_at' => now()->subMonth(),
    ]);

    OrderItem::factory()->create([
        'order_id' => $completedOrder->id,
        'product_id' => $mango->id,
        'quantity' => 2,
        'price' => 28000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $completedOrder->id,
        'product_id' => $kiwi->id,
        'quantity' => 1,
        'price' => 58000,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('#1 Mangga Harum Manis')
        ->assertSee('Terjual 2 kg')
        ->assertSee('#2 Kiwi Zespri')
        ->assertDontSee('#1 Leci Merah Baru')
        ->assertDontSee('#2 Leci Merah Baru')
        ->assertDontSee('#3 Leci Merah Baru');
});

test('produk tanpa ulasan menampilkan bintang 0.0 dan produk dengan lebih dari 4 ulasan menyediakan modal filter bintang', function () {
    $product = Product::factory()->create([
        'name' => 'Jambu Kristal Pilihan',
        'slug' => 'jambu-kristal-pilihan',
        'stock' => 15,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Melon Segar Baru',
        'slug' => 'melon-segar-baru',
        'stock' => 10,
        'is_active' => true,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('0.0')
        ->assertSee('(0)');

    $buyers = User::factory()->buyer()->count(5)->create();

    foreach ($buyers as $index => $buyer) {
        $order = Order::factory()->selesai()->create(['user_id' => $buyer->id]);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => $product->price,
        ]);

        Review::factory()->create([
            'user_id' => $buyer->id,
            'product_id' => $product->id,
            'order_id' => $order->id,
            'rating' => $index === 0 ? 3 : 5,
            'comment' => "Komentar ulasan ke-{$index}",
            'created_at' => now()->subMinutes(5 - $index),
        ]);
    }

    Livewire::test(ProductDetail::class, ['slug' => $product->slug])
        ->assertSee('Lihat Semua Ulasan (5)')
        ->assertSee('Komentar ulasan ke-4')
        ->assertDontSee('Komentar ulasan ke-0')
        ->call('openReviewsModal')
        ->assertSet('showReviewsModal', true)
        ->assertSee('Komentar ulasan ke-0')
        ->call('filterReviews', 3)
        ->assertSee('Komentar ulasan ke-0')
        ->call('filterReviews', 2)
        ->assertSee('Belum ada ulasan dengan rating 2 bintang.')
        ->call('closeReviewsModal')
        ->assertSet('showReviewsModal', false);
});

test('buyer terautentikasi melihat komponen badge wishlist keranjang dan pesanan pada navbar storefront', function () {
    $buyer = User::factory()->buyer()->create();

    $this->actingAs($buyer)
        ->get(route('home'))
        ->assertOk()
        ->assertSeeLivewire(NavbarCartBadge::class)
        ->assertSee('Menu akun')
        ->assertSee('Wishlist Favorit')
        ->assertSee('Keranjang Belanja')
        ->assertSee('Riwayat Pesanan');
});
