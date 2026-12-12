<?php

use App\Livewire\Admin\ProductManagement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Testing\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/**
 * Create a fake image upload using UploadedFile::fake()->image() when ext-gd is available,
 * falling back to valid minimal image bytes when CLI PHP runs without ext-gd.
 */
function makeFakeImageUpload(string $filename): File
{
    if (function_exists('imagecreatetruecolor')) {
        return UploadedFile::fake()->image($filename, 300, 300);
    }

    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    // Minimal valid 1x1 PNG or JPEG binary header so finfo_file detects genuine image MIME types
    $bytes = $extension === 'png'
        ? base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==')
        : base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');

    return UploadedFile::fake()->createWithContent($filename, $bytes);
}

test('hanya admin yang dapat mengakses halaman kelola produk sedangkan buyer mendapat 403 dan guest diarahkan ke login', function () {
    $this->get(route('admin.products'))
        ->assertRedirect(route('login'));

    $buyer = User::factory()->buyer()->create();

    $this->actingAs($buyer)
        ->get(route('admin.products'))
        ->assertForbidden();

    $admin = User::factory()->admin()->create([
        'name' => 'Admin Utama Fruitopia',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.products'))
        ->assertOk()
        ->assertSeeLivewire(ProductManagement::class)
        ->assertSee('Kelola Produk & Stok')
        ->assertSee('Admin Utama Fruitopia')
        ->assertSee('wire:navigate', false);
});

test('admin berhasil menambah produk baru lengkap dengan upload gambar dan slug unik otomatis', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $photo = makeFakeImageUpload('mangga-harum-manis.jpg');

    $component = Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->assertSeeHtml('wire:poll.30s.visible')
        ->call('create')
        ->assertSet('showProductModal', true)
        ->assertDontSeeHtml('wire:poll.30s.visible')
        ->set('name', 'Mangga Harum Manis')
        ->set('price', 28500)
        ->set('stock', 25)
        ->set('description', 'Mangga segar manis pilihan langsung dari kebun Probolinggo.')
        ->set('is_active', true)
        ->set('image', $photo)
        ->assertSee('Pratinjau foto baru')
        ->call('save');

    $component
        ->assertHasNoErrors()
        ->assertSet('showProductModal', false)
        ->assertSee('Produk baru berhasil ditambahkan.')
        ->assertSee('Rp 28.500');

    $product = Product::query()->where('slug', 'mangga-harum-manis')->first();

    expect($product)->not->toBeNull()
        ->and($product->name)->toBe('Mangga Harum Manis')
        ->and($product->price)->toBe(28500)
        ->and($product->stock)->toBe(25)
        ->and($product->is_active)->toBeTrue();

    Storage::disk('public')->assertExists($product->image);

    // Tambah produk kedua dengan nama yang sama untuk memastikan slug tetap unik
    Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->call('create')
        ->set('name', 'Mangga Harum Manis')
        ->set('price', 30000)
        ->set('stock', 10)
        ->set('unit', 'pack')
        ->set('description', 'Mangga grade super kemasan 1 kg.')
        ->set('image', makeFakeImageUpload('mangga-kedua.png'))
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('products', [
        'name' => 'Mangga Harum Manis',
        'slug' => 'mangga-harum-manis-2',
        'unit' => 'pack',
    ]);
});

test('admin berhasil mengubah data produk dan memperbarui gambar serta menghapus gambar lama', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $oldImagePath = makeFakeImageUpload('apel-lama.jpg')->store('products', 'public');

    $product = Product::factory()->create([
        'name' => 'Apel Malang',
        'slug' => 'apel-malang',
        'price' => 22000,
        'stock' => 15,
        'description' => 'Deskripsi lama apel malang.',
        'image' => $oldImagePath,
        'is_active' => true,
    ]);

    $newPhoto = makeFakeImageUpload('apel-baru.png');

    Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->call('edit', $product->id)
        ->assertSet('editingProductId', $product->id)
        ->assertSet('name', 'Apel Malang')
        ->set('name', 'Apel Malang Premium')
        ->set('price', 32000)
        ->set('stock', 40)
        ->set('description', 'Apel Malang renyah manis panen pagi.')
        ->set('is_active', false)
        ->set('image', $newPhoto)
        ->call('save')
        ->assertHasNoErrors()
        ->assertSee('Perubahan produk berhasil disimpan.');

    $product->refresh();

    expect($product->name)->toBe('Apel Malang Premium')
        ->and($product->slug)->toBe('apel-malang-premium')
        ->and($product->price)->toBe(32000)
        ->and($product->stock)->toBe(40)
        ->and($product->is_active)->toBeFalse()
        ->and($product->image)->not->toBe($oldImagePath);

    Storage::disk('public')->assertMissing($oldImagePath);
    Storage::disk('public')->assertExists($product->image);
});

test('admin berhasil mengoreksi maupun menambah stok dan sistem menolak stok akhir negatif', function () {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create([
        'name' => 'Jeruk Medan',
        'slug' => 'jeruk-medan',
        'stock' => 5,
    ]);

    // 1. Tambah stok masuk (+12) -> stok menjadi 17
    Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->call('manageStock', $product->id)
        ->set('stockMode', 'adjust')
        ->set('stockAmount', 12)
        ->call('saveStock')
        ->assertHasNoErrors()
        ->assertSet('showStockModal', false);

    expect($product->refresh()->stock)->toBe(17);

    // 2. Koreksi stok akhir langsung menjadi 4
    Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->call('manageStock', $product->id)
        ->set('stockMode', 'set')
        ->set('stockAmount', 4)
        ->call('saveStock')
        ->assertHasNoErrors();

    expect($product->refresh()->stock)->toBe(4);

    // 3. Tolak jika koreksi stok akhir bernilai negatif (< 0)
    Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->call('manageStock', $product->id)
        ->set('stockMode', 'set')
        ->set('stockAmount', -3)
        ->call('saveStock')
        ->assertHasErrors(['stockAmount'])
        ->assertSee('Stok akhir tidak boleh negatif');

    expect($product->refresh()->stock)->toBe(4);

    // 4. Tolak jika pengurangan stok menyebabkan stok akhir di bawah 0 (4 - 10 = -6)
    Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->call('manageStock', $product->id)
        ->set('stockMode', 'adjust')
        ->set('stockAmount', -10)
        ->call('saveStock')
        ->assertHasErrors(['stockAmount'])
        ->assertSee('Stok akhir tidak boleh negatif');

    expect($product->refresh()->stock)->toBe(4);
});

test('produk yang belum pernah memiliki order_items terhapus permanen beserta file fotonya', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $customPhotoPath = makeFakeImageUpload('anggur-hijau.jpg')->store('products', 'public');
    Storage::disk('public')->put(Product::DEFAULT_IMAGE, 'default-seeder-image');

    $customProduct = Product::factory()->create([
        'name' => 'Anggur Shine Muscat',
        'slug' => 'anggur-shine-muscat',
        'image' => $customPhotoPath,
    ]);

    $seededProduct = Product::factory()->create([
        'name' => 'Pisang Raja',
        'slug' => 'pisang-raja',
        'image' => Product::DEFAULT_IMAGE,
    ]);

    Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->call('deleteProduct', $customProduct->id)
        ->assertSee('Produk berhasil dihapus permanen.')
        ->call('deleteProduct', $seededProduct->id)
        ->assertSee('Produk berhasil dihapus permanen.');

    $this->assertModelMissing($customProduct);
    $this->assertModelMissing($seededProduct);

    Storage::disk('public')->assertMissing($customPhotoPath);
    Storage::disk('public')->assertExists(Product::DEFAULT_IMAGE);
});

test('produk yang sudah pernah memiliki order_items tidak dihapus melainkan dinonaktifkan', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $buyer = User::factory()->buyer()->create();
    $photoPath = makeFakeImageUpload('durian-monthong.jpg')->store('products', 'public');

    $orderedProduct = Product::factory()->create([
        'name' => 'Durian Monthong Super',
        'slug' => 'durian-monthong-super',
        'price' => 95000,
        'stock' => 8,
        'image' => $photoPath,
        'is_active' => true,
    ]);

    $order = Order::factory()->create([
        'user_id' => $buyer->id,
        'total_price' => 95000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $order->id,
        'product_id' => $orderedProduct->id,
        'quantity' => 1,
        'price' => 95000,
    ]);

    Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->call('deleteProduct', $orderedProduct->id)
        ->assertSee('Produk pernah dipesan. Produk dinonaktifkan agar riwayat pesanan tetap aman.');

    $this->assertModelExists($orderedProduct);

    expect($orderedProduct->refresh()->is_active)->toBeFalse();

    Storage::disk('public')->assertExists($photoPath);
});

test('tabel produk menampilkan badge indikator stok otomatis serta mendukung pencarian dan filter', function () {
    $admin = User::factory()->admin()->create();

    Product::factory()->create([
        'name' => 'Semangka Merah',
        'slug' => 'semangka-merah',
        'price' => 25000,
        'stock' => 20,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Melon Golden',
        'slug' => 'melon-golden',
        'price' => 45000,
        'stock' => 3,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Kiwi Zespri',
        'slug' => 'kiwi-zespri',
        'price' => 58000,
        'stock' => 0,
        'is_active' => true,
    ]);

    Livewire::actingAs($admin)
        ->test(ProductManagement::class)
        ->assertSee('Rp 25.000')
        ->assertSee('Tersedia')
        ->assertSee('Stok Menipis')
        ->assertSee('Habis')
        ->set('search', 'Melon')
        ->assertSee('Melon Golden')
        ->assertDontSee('Semangka Merah')
        ->set('search', '')
        ->set('stockFilter', 'out')
        ->assertSee('Kiwi Zespri')
        ->assertDontSee('Semangka Merah');
});
