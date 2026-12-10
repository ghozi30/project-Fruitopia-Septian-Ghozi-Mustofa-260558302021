<?php

use App\Livewire\Admin\OrderManagement;
use App\Livewire\Storefront\NavbarOrdersBadge;
use App\Livewire\Storefront\OrderHistory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Support\OrderStatusBadgeTracker;
use Livewire\Livewire;

test('buyer hanya bisa melihat pesanannya sendiri dan mendapat 403 forbidden jika mengakses atau membatalkan pesanan milik buyer lain', function () {
    $buyerA = User::factory()->buyer()->create(['name' => 'Pembeli Satu']);
    $buyerB = User::factory()->buyer()->create(['name' => 'Pembeli Dua']);
    $admin = User::factory()->admin()->create();

    $product = Product::factory()->create([
        'name' => 'Semangka Tanpa Biji',
        'slug' => 'semangka-tanpa-biji',
        'stock' => 15,
    ]);

    $orderA = Order::factory()->menunggu()->create([
        'order_number' => 'INV-20261101-BUYERA',
        'user_id' => $buyerA->id,
        'total_price' => 50000,
    ]);

    $orderB = Order::factory()->menunggu()->create([
        'order_number' => 'INV-20261101-BUYERB',
        'user_id' => $buyerB->id,
        'total_price' => 75000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $orderB->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => 37500,
    ]);

    // 1. Buyer A hanya melihat pesanannya sendiri pada halaman /orders
    $this->actingAs($buyerA)
        ->get(route('orders.index'))
        ->assertOk()
        ->assertSeeLivewire(OrderHistory::class)
        ->assertSeeHtml('wire:poll.30s.visible')
        ->assertSee('INV-20261101-BUYERA')
        ->assertDontSee('INV-20261101-BUYERB');

    // 2. Buyer A ditolak dengan 403 saat membuka route detail milik Buyer B
    $this->actingAs($buyerA)
        ->get(route('orders.show', $orderB))
        ->assertForbidden();

    // 3. Buyer A ditolak dengan 403 saat memanggil aksi viewOrderDetail milik Buyer B
    Livewire::actingAs($buyerA)
        ->test(OrderHistory::class)
        ->call('viewOrderDetail', $orderB->id)
        ->assertForbidden();

    // 4. Buyer A ditolak dengan 403 saat mencoba membatalkan pesanan milik Buyer B
    Livewire::actingAs($buyerA)
        ->test(OrderHistory::class)
        ->call('cancelOrder', $orderB->id)
        ->assertForbidden();

    expect($orderB->refresh()->status)->toBe(Order::STATUS_MENUNGGU)
        ->and($product->refresh()->stock)->toBe(15);

    // 5. Proteksi role pada route buyer & admin
    $this->actingAs($admin)->get(route('cart.index'))->assertForbidden();
    $this->actingAs($admin)->get(route('orders.index'))->assertForbidden();
    $this->actingAs($buyerA)->get(route('admin.orders'))->assertForbidden();
});

test('buyer berhasil membatalkan pesanan berstatus menunggu sehingga stok kembali semula dan ditolak jika status sudah diproses dikirim atau selesai', function () {
    $buyer = User::factory()->buyer()->create();

    $melon = Product::factory()->create([
        'name' => 'Melon Golden',
        'slug' => 'melon-golden',
        'price' => 45000,
        'stock' => 7,
    ]);

    $kiwi = Product::factory()->create([
        'name' => 'Kiwi Zespri',
        'slug' => 'kiwi-zespri',
        'price' => 60000,
        'stock' => 4,
    ]);

    $waitingOrder = Order::factory()->menunggu()->create([
        'order_number' => 'INV-20261101-WAIT01',
        'user_id' => $buyer->id,
        'total_price' => 210000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $waitingOrder->id,
        'product_id' => $melon->id,
        'quantity' => 2,
        'price' => 45000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $waitingOrder->id,
        'product_id' => $kiwi->id,
        'quantity' => 2,
        'price' => 60000,
    ]);

    // Pembeli membatalkan pesanan yang masih "menunggu" -> status menjadi dibatalkan & stok kembali (+2 masing-masing)
    Livewire::actingAs($buyer)
        ->test(OrderHistory::class)
        ->call('cancelOrder', $waitingOrder->id)
        ->assertHasNoErrors()
        ->assertSee('berhasil dibatalkan dan stok buah telah dikembalikan');

    expect($waitingOrder->refresh()->status)->toBe(Order::STATUS_DIBATALKAN)
        ->and($melon->refresh()->stock)->toBe(9)
        ->and($kiwi->refresh()->stock)->toBe(6);

    // Pesanan yang sudah "diproses", "dikirim", atau "selesai" tidak boleh dibatalkan oleh buyer
    foreach ([Order::STATUS_DIPROSES, Order::STATUS_DIKIRIM, Order::STATUS_SELESAI] as $nonCancellableStatus) {
        $lockedForBuyerOrder = Order::factory()->create([
            'user_id' => $buyer->id,
            'status' => $nonCancellableStatus,
            'total_price' => 45000,
        ]);

        OrderItem::factory()->create([
            'order_id' => $lockedForBuyerOrder->id,
            'product_id' => $melon->id,
            'quantity' => 1,
            'price' => 45000,
        ]);

        Livewire::actingAs($buyer)
            ->test(OrderHistory::class)
            ->call('cancelOrder', $lockedForBuyerOrder->id)
            ->assertHasErrors(['order'])
            ->assertSee('tidak dapat dibatalkan');

        expect($lockedForBuyerOrder->refresh()->status)->toBe($nonCancellableStatus)
            ->and($melon->refresh()->stock)->toBe(9);
    }
});

test('buyer dapat membuka menutup dan mengonfirmasi custom modal pembatalan pesanan tanpa wire:confirm bawaan browser', function () {
    $buyer = User::factory()->buyer()->create();

    $apple = Product::factory()->create([
        'name' => 'Apel Fuji',
        'slug' => 'apel-fuji',
        'price' => 38000,
        'stock' => 10,
    ]);

    $waitingOrder = Order::factory()->menunggu()->create([
        'order_number' => 'INV-20261104-MODAL1',
        'user_id' => $buyer->id,
        'total_price' => 76000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $waitingOrder->id,
        'product_id' => $apple->id,
        'quantity' => 2,
        'price' => 38000,
    ]);

    Livewire::actingAs($buyer)
        ->test(OrderHistory::class)
        ->assertDontSeeHtml('wire:confirm')
        ->call('openCancelModal', $waitingOrder->id)
        ->assertSet('showCancelModal', true)
        ->assertSet('cancellingOrderId', $waitingOrder->id)
        ->assertSet('cancellingOrderNumber', 'INV-20261104-MODAL1')
        ->assertSee('Batalkan Pesanan Ini?')
        ->assertSee('dikembalikan secara otomatis')
        ->assertSee('Ya, Batalkan Pesanan')
        ->call('closeCancelModal')
        ->assertSet('showCancelModal', false)
        ->assertSet('cancellingOrderId', null)
        ->call('openCancelModal', $waitingOrder->id)
        ->call('confirmCancelOrder')
        ->assertHasNoErrors()
        ->assertSet('showCancelModal', false)
        ->assertSee('berhasil dibatalkan dan stok buah telah dikembalikan');

    expect($waitingOrder->refresh()->status)->toBe(Order::STATUS_DIBATALKAN)
        ->and($apple->refresh()->stock)->toBe(12);
});

test('admin dapat mengubah status pesanan secara berurutan mengembalikan stok saat membatalkan menunggu atau diproses dan menolak perubahan pada pesanan selesai atau dibatalkan', function () {
    $admin = User::factory()->admin()->create();
    $buyer = User::factory()->buyer()->create(['name' => 'Rina Permata']);

    $strawberry = Product::factory()->create([
        'name' => 'Stroberi Ciwidey',
        'slug' => 'stroberi-ciwidey',
        'price' => 40000,
        'stock' => 10,
    ]);

    // 1. Alur berurutan penuh: menunggu -> diproses -> dikirim -> selesai (lalu terkunci)
    $sequentialOrder = Order::factory()->menunggu()->create([
        'order_number' => 'INV-20261101-SEQ001',
        'user_id' => $buyer->id,
        'total_price' => 80000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $sequentialOrder->id,
        'product_id' => $strawberry->id,
        'quantity' => 2,
        'price' => 40000,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.orders'))
        ->assertOk()
        ->assertSeeLivewire(OrderManagement::class)
        ->assertSeeHtml('wire:poll.30s.visible')
        ->assertSee('INV-20261101-SEQ001')
        ->assertSee('Proses Pesanan');

    $adminComponent = Livewire::actingAs($admin)->test(OrderManagement::class);

    // Tolak lompatan status tidak berurutan (menunggu langsung ke dikirim / selesai)
    $adminComponent
        ->call('updateStatus', $sequentialOrder->id, Order::STATUS_DIKIRIM)
        ->assertHasErrors(['order']);

    expect($sequentialOrder->refresh()->status)->toBe(Order::STATUS_MENUNGGU);

    // Tahap 1: menunggu -> diproses
    $adminComponent
        ->call('advanceStatus', $sequentialOrder->id)
        ->assertHasNoErrors();

    expect($sequentialOrder->refresh()->status)->toBe(Order::STATUS_DIPROSES);

    // Tahap 2: diproses -> dikirim
    $adminComponent
        ->call('advanceStatus', $sequentialOrder->id)
        ->assertHasNoErrors();

    expect($sequentialOrder->refresh()->status)->toBe(Order::STATUS_DIKIRIM);

    // Pesanan yang sudah "dikirim" tidak boleh dibatalkan oleh admin
    $adminComponent
        ->call('cancelOrder', $sequentialOrder->id)
        ->assertHasErrors(['order']);

    expect($sequentialOrder->refresh()->status)->toBe(Order::STATUS_DIKIRIM)
        ->and($strawberry->refresh()->stock)->toBe(10);

    // Tahap 3: dikirim -> selesai
    $adminComponent
        ->call('advanceStatus', $sequentialOrder->id)
        ->assertHasNoErrors();

    expect($sequentialOrder->refresh()->status)->toBe(Order::STATUS_SELESAI);

    // Pesanan berstatus "selesai" bersifat TERKUNCI: tolak advanceStatus, updateStatus, maupun cancelOrder
    $adminComponent
        ->call('advanceStatus', $sequentialOrder->id)
        ->assertHasErrors(['order'])
        ->call('updateStatus', $sequentialOrder->id, Order::STATUS_DIPROSES)
        ->assertHasErrors(['order'])
        ->call('cancelOrder', $sequentialOrder->id)
        ->assertHasErrors(['order']);

    expect($sequentialOrder->refresh()->status)->toBe(Order::STATUS_SELESAI)
        ->and($strawberry->refresh()->stock)->toBe(10);

    // 2. Admin membatalkan pesanan berstatus "menunggu" -> stok kembali otomatis (+3 -> jadi 13) & terkunci
    $waitingOrder = Order::factory()->menunggu()->create([
        'order_number' => 'INV-20261101-ADM001',
        'user_id' => $buyer->id,
        'total_price' => 120000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $waitingOrder->id,
        'product_id' => $strawberry->id,
        'quantity' => 3,
        'price' => 40000,
    ]);

    $adminComponent
        ->call('cancelOrder', $waitingOrder->id)
        ->assertHasNoErrors()
        ->assertSee('stok produk berhasil dikembalikan secara otomatis');

    expect($waitingOrder->refresh()->status)->toBe(Order::STATUS_DIBATALKAN)
        ->and($strawberry->refresh()->stock)->toBe(13);

    // Pesanan berstatus "dibatalkan" bersifat TERKUNCI: tidak bisa diproses atau dibatalkan ulang
    $adminComponent
        ->call('advanceStatus', $waitingOrder->id)
        ->assertHasErrors(['order'])
        ->call('updateStatus', $waitingOrder->id, Order::STATUS_DIPROSES)
        ->assertHasErrors(['order'])
        ->call('cancelOrder', $waitingOrder->id)
        ->assertHasErrors(['order']);

    expect($waitingOrder->refresh()->status)->toBe(Order::STATUS_DIBATALKAN)
        ->and($strawberry->refresh()->stock)->toBe(13);

    // 3. Admin membatalkan pesanan berstatus "diproses" -> stok juga kembali otomatis (+4 -> jadi 17)
    $processingOrder = Order::factory()->diproses()->create([
        'order_number' => 'INV-20261101-ADM002',
        'user_id' => $buyer->id,
        'total_price' => 160000,
    ]);

    OrderItem::factory()->create([
        'order_id' => $processingOrder->id,
        'product_id' => $strawberry->id,
        'quantity' => 4,
        'price' => 40000,
    ]);

    $adminComponent
        ->call('cancelOrder', $processingOrder->id)
        ->assertHasNoErrors();

    expect($processingOrder->refresh()->status)->toBe(Order::STATUS_DIBATALKAN)
        ->and($strawberry->refresh()->stock)->toBe(17);

    // 4. Filter pencarian & modal detail pesanan admin berjalan baik
    $adminComponent
        ->set('search', 'Rina Permata')
        ->assertSee('INV-20261101-SEQ001')
        ->call('viewDetail', $sequentialOrder->id)
        ->assertSet('showDetailModal', true)
        ->assertSee('Stroberi Ciwidey')
        ->call('closeDetailModal')
        ->assertSet('showDetailModal', false);
});

test('badge notifikasi status pesanan tampil pada tab yang punya pembaruan terbaru dan hilang saat tab diklik', function () {
    $buyer = User::factory()->buyer()->create();

    $waitingOrder = Order::factory()->menunggu()->create([
        'user_id' => $buyer->id,
        'updated_at' => now(),
    ]);

    $shippedOrder = Order::factory()->dikirim()->create([
        'user_id' => $buyer->id,
        'updated_at' => now(),
    ]);

    $this->actingAs($buyer);

    Livewire::test(NavbarOrdersBadge::class)
        ->assertSet('unreadCount', 2);

    $historyComponent = Livewire::test(OrderHistory::class)
        ->assertSee('1 pembaruan baru');

    $historyComponent
        ->call('selectStatusTab', Order::STATUS_DIKIRIM)
        ->assertSet('statusFilter', Order::STATUS_DIKIRIM)
        ->assertDispatched('orders-badge-updated');

    $unreadAfterClick = OrderStatusBadgeTracker::unreadCounts($buyer->id);
    expect($unreadAfterClick[Order::STATUS_DIKIRIM])->toBe(0)
        ->and($unreadAfterClick[Order::STATUS_MENUNGGU])->toBe(1);

    Livewire::test(NavbarOrdersBadge::class)
        ->assertSet('unreadCount', 1);

    $waitingOrder->forceFill([
        'status' => Order::STATUS_DIPROSES,
        'updated_at' => now()->addSecond(),
    ])->save();

    $unreadAfterTransition = OrderStatusBadgeTracker::unreadCounts($buyer->id);
    expect($unreadAfterTransition[Order::STATUS_DIPROSES])->toBe(1)
        ->and($unreadAfterTransition[Order::STATUS_MENUNGGU])->toBe(0);
});
