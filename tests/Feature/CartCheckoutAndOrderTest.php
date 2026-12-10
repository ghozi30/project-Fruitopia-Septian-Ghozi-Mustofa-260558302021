<?php

use App\Livewire\Storefront\CartPage;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

test('buyer dapat mengubah jumlah item di keranjang menghapus item dan ditolak jika menambah jumlah melebihi stok produk', function () {
    $buyer = User::factory()->buyer()->create();

    $product = Product::factory()->create([
        'name' => 'Mangga Harum Manis',
        'slug' => 'mangga-harum-manis',
        'price' => 30000,
        'stock' => 3,
        'is_active' => true,
    ]);

    $cartItem = Cart::factory()->create([
        'user_id' => $buyer->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $this->actingAs($buyer)
        ->get(route('cart.index'))
        ->assertOk()
        ->assertSeeLivewire(CartPage::class)
        ->assertSeeHtml('wire:poll.30s.visible')
        ->assertSee('Mangga Harum Manis')
        ->assertSee('Rp 60.000');

    // Tambah +1 hingga mencapai batas stok maksimal (3 buah -> Rp 90.000)
    Livewire::actingAs($buyer)
        ->test(CartPage::class)
        ->call('incrementQuantity', $cartItem->id)
        ->assertHasNoErrors()
        ->assertDispatched('cart-updated')
        ->assertSee('Rp 90.000');

    expect($cartItem->refresh()->quantity)->toBe(3);

    // Ditolak saat mencoba menambah lagi melebihi stok tersedia (4 > 3)
    Livewire::actingAs($buyer)
        ->test(CartPage::class)
        ->call('incrementQuantity', $cartItem->id)
        ->assertHasErrors(['cart'])
        ->assertSee('tidak boleh melebihi sisa stok tersedia');

    expect($cartItem->refresh()->quantity)->toBe(3);

    // Ditolak juga jika updateQuantity dipanggil langsung melebihi stok
    Livewire::actingAs($buyer)
        ->test(CartPage::class)
        ->call('updateQuantity', $cartItem->id, 10)
        ->assertHasErrors(['cart']);

    expect($cartItem->refresh()->quantity)->toBe(3);

    // Kurangi jumlah kembali ke 1 buah (batas minimal 1)
    Livewire::actingAs($buyer)
        ->test(CartPage::class)
        ->call('decrementQuantity', $cartItem->id)
        ->call('decrementQuantity', $cartItem->id)
        ->assertDispatched('cart-updated')
        ->assertSee('Rp 30.000')
        // Menekan kurang saat sudah 1 tidak membuat jumlah menjadi 0
        ->call('decrementQuantity', $cartItem->id);

    expect($cartItem->refresh()->quantity)->toBe(1);

    // Hapus item dari keranjang
    Livewire::actingAs($buyer)
        ->test(CartPage::class)
        ->call('removeItem', $cartItem->id)
        ->assertDispatched('cart-updated')
        ->assertSee('dihapus dari keranjang');

    $this->assertModelMissing($cartItem);
});

test('halaman keranjang otomatis mengisi shipping_phone dan shipping_address dari data profil buyer', function () {
    $buyer = User::factory()->buyer()->create([
        'phone' => '081298765432',
        'address' => 'Jl. Kebun Jeruk Segar No. 45, Bandung',
    ]);

    Product::factory()->create([
        'name' => 'Apel Fuji',
        'slug' => 'apel-fuji',
        'price' => 40000,
        'stock' => 10,
        'is_active' => true,
    ]);

    Livewire::actingAs($buyer)
        ->test(CartPage::class)
        ->assertSet('shipping_phone', '081298765432')
        ->assertSet('shipping_address', 'Jl. Kebun Jeruk Segar No. 45, Bandung');
});

test('proses checkout COD berhasil membuat orders dan order_items dengan harga snapshot mengurangi stok akurat dan mengosongkan keranjang buyer', function () {
    $buyer = User::factory()->buyer()->create([
        'phone' => '081355556666',
        'address' => 'Jl. Melati Indah No. 88, Surabaya',
    ]);

    $otherBuyer = User::factory()->buyer()->create();

    $mango = Product::factory()->create([
        'name' => 'Mangga Gedong Gincu',
        'slug' => 'mangga-gedong-gincu',
        'price' => 35000,
        'stock' => 10,
        'is_active' => true,
    ]);

    $grape = Product::factory()->create([
        'name' => 'Anggur Shine Muscat',
        'slug' => 'anggur-shine-muscat',
        'price' => 80000,
        'stock' => 6,
        'is_active' => true,
    ]);

    // Total = (2 * 35.000) + (3 * 80.000) = 70.000 + 240.000 = Rp 310.000
    Cart::factory()->create([
        'user_id' => $buyer->id,
        'product_id' => $mango->id,
        'quantity' => 2,
    ]);

    Cart::factory()->create([
        'user_id' => $buyer->id,
        'product_id' => $grape->id,
        'quantity' => 3,
    ]);

    // Pastikan keranjang milik pembeli lain tidak ikut terhapus
    $otherBuyerCart = Cart::factory()->create([
        'user_id' => $otherBuyer->id,
        'product_id' => $mango->id,
        'quantity' => 1,
    ]);

    Livewire::actingAs($buyer)
        ->test(CartPage::class)
        ->set('shipping_phone', '081399990000')
        ->set('shipping_address', 'Jl. Anggrek Raya Blok C2 No. 10, Sidoarjo')
        ->call('checkout')
        ->assertHasNoErrors()
        ->assertDispatched('cart-updated')
        ->assertRedirect(route('orders.index', absolute: false));

    $order = Order::query()->where('user_id', $buyer->id)->first();

    expect($order)->not->toBeNull()
        ->and($order->order_number)->toMatch('/^INV-\d{8}-[A-Z0-9]{6}$/')
        ->and($order->total_price)->toBe(310000)
        ->and($order->status)->toBe(Order::STATUS_MENUNGGU)
        ->and($order->payment_method)->toBe('COD')
        ->and($order->shipping_phone)->toBe('081399990000')
        ->and($order->shipping_address)->toBe('Jl. Anggrek Raya Blok C2 No. 10, Sidoarjo');

    // Harga produk diubah admin setelah transaksi untuk memastikan order_items tetap menyimpan harga snapshot
    $mango->update(['price' => 50000]);

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $mango->id,
        'quantity' => 2,
        'price' => 35000,
    ]);

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $grape->id,
        'quantity' => 3,
        'price' => 80000,
    ]);

    // Stok masing-masing produk berkurang secara akurat
    expect($mango->refresh()->stock)->toBe(8)
        ->and($grape->refresh()->stock)->toBe(3);

    // Keranjang milik buyer kosong, sedangkan keranjang buyer lain tetap utuh
    expect(Cart::query()->where('user_id', $buyer->id)->count())->toBe(0);
    $this->assertModelExists($otherBuyerCart);

    // Profil buyer yang sebelumnya sudah terisi tidak tertimpa oleh alamat pengiriman sementara
    expect($buyer->refresh()->phone)->toBe('081355556666')
        ->and($buyer->address)->toBe('Jl. Melati Indah No. 88, Surabaya');
});

test('checkout COD otomatis menyimpan nomor HP dan alamat ke profil buyer jika sebelumnya masih kosong serta menampilkan loading state tombol', function () {
    $buyer = User::factory()->buyer()->create([
        'phone' => null,
        'address' => null,
    ]);

    $avocado = Product::factory()->create([
        'name' => 'Alpukat Mentega',
        'slug' => 'alpukat-mentega',
        'price' => 42000,
        'stock' => 10,
        'is_active' => true,
    ]);

    Cart::factory()->create([
        'user_id' => $buyer->id,
        'product_id' => $avocado->id,
        'quantity' => 2,
    ]);

    Livewire::actingAs($buyer)
        ->test(CartPage::class)
        ->assertSee('Buat Pesanan (COD)')
        ->assertSee('Memproses Pesanan...')
        ->assertSeeHtml('wire:loading.attr="disabled"')
        ->set('shipping_phone', '081277778888')
        ->set('shipping_address', 'Jl. Buah Tropis No. 17, Malang')
        ->call('checkout')
        ->assertHasNoErrors()
        ->assertRedirect(route('orders.index', absolute: false));

    $buyer->refresh();

    expect($buyer->phone)->toBe('081277778888')
        ->and($buyer->address)->toBe('Jl. Buah Tropis No. 17, Malang');
});

test('jika saat checkout stok produk tiba-tiba kurang dari jumlah di keranjang maka seluruh transaksi di-rollback sepenuhnya', function () {
    $buyer = User::factory()->buyer()->create([
        'phone' => '081211112222',
        'address' => 'Jl. Diponegoro No. 12, Semarang',
    ]);

    $availableFruit = Product::factory()->create([
        'name' => 'Jeruk Medan Manis',
        'slug' => 'jeruk-medan-manis',
        'price' => 28000,
        'stock' => 12,
        'is_active' => true,
    ]);

    $scarceFruit = Product::factory()->create([
        'name' => 'Durian Monthong Super',
        'slug' => 'durian-monthong-super',
        'price' => 110000,
        'stock' => 5,
        'is_active' => true,
    ]);

    Cart::factory()->create([
        'user_id' => $buyer->id,
        'product_id' => $availableFruit->id,
        'quantity' => 3,
    ]);

    Cart::factory()->create([
        'user_id' => $buyer->id,
        'product_id' => $scarceFruit->id,
        'quantity' => 4,
    ]);

    $component = Livewire::actingAs($buyer)->test(CartPage::class);

    // Simulasikan stok Durian tiba-tiba berkurang menjadi 2 sesaat sebelum tombol checkout ditekan
    $scarceFruit->update(['stock' => 2]);

    $component
        ->call('checkout')
        ->assertHasErrors(['cart'])
        ->assertNoRedirect()
        ->assertSee('Stok Durian Monthong Super tidak mencukupi');

    // Pastikan rollback penuh: tidak ada order & order_items, stok KEDUA produk utuh, dan keranjang utuh
    expect(Order::query()->count())->toBe(0)
        ->and(OrderItem::query()->count())->toBe(0)
        ->and($availableFruit->refresh()->stock)->toBe(12)
        ->and($scarceFruit->refresh()->stock)->toBe(2)
        ->and(Cart::query()->where('user_id', $buyer->id)->count())->toBe(2);
});
