<?php

use App\Livewire\Admin\Dashboard;
use App\Livewire\Storefront\FruitAiAssistant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Livewire;

test('halaman admin dashboard tetap menampilkan keempat kartu ringkasan dengan angka 0 saat database belum memiliki transaksi', function () {
    $buyer = User::factory()->buyer()->create();
    $admin = User::factory()->admin()->create(['name' => 'Admin Segar']);

    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->actingAs($buyer)->get(route('admin.dashboard'))->assertForbidden();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSeeLivewire(Dashboard::class)
        ->assertSee('Dashboard Admin Fruitopia')
        ->assertSeeHtml('wire:poll.30s.visible')
        ->assertSee('Pesanan Hari Ini')
        ->assertSee('Total Pendapatan (Selesai)')
        ->assertSee('Rp 0')
        ->assertSee('Pesanan Menunggu')
        ->assertSee('Produk Stok Menipis')
        ->assertSee('Seluruh stok buah mencukupi!')
        ->assertSee('Belum ada data penjualan selesai');

    Livewire::actingAs($admin)
        ->test(Dashboard::class)
        ->assertViewHas('todayOrdersCount', 0)
        ->assertViewHas('completedRevenueTotal', 0)
        ->assertViewHas('formattedCompletedRevenue', 'Rp 0')
        ->assertViewHas('todayCompletedRevenue', 0)
        ->assertViewHas('pendingOrdersCount', 0)
        ->assertViewHas('lowStockCount', 0)
        ->assertViewHas('monthlySalesChart', [
            'labels' => Dashboard::MONTH_LABELS,
            'values' => array_fill(0, 12, 0),
        ])
        ->assertViewHas('topProductsChart', [
            'labels' => [],
            'values' => [],
            'items' => [],
        ]);
});

test('perhitungan pendapatan dan grafik 5 buah terlaris di dashboard hanya menghitung pesanan selesai dan mengabaikan status lainnya', function () {
    $this->travelTo(Carbon::create(2026, 5, 15, 10, 30, 0));

    $admin = User::factory()->admin()->create();
    $buyer = User::factory()->buyer()->create();

    $mango = Product::factory()->create(['name' => 'Mangga Harum Manis', 'slug' => 'mangga-harum-manis', 'price' => 30000, 'stock' => 20]);
    $apple = Product::factory()->create(['name' => 'Apel Fuji', 'slug' => 'apel-fuji', 'price' => 40000, 'stock' => 20]);
    $grape = Product::factory()->create(['name' => 'Anggur Muscat', 'slug' => 'anggur-muscat', 'price' => 75000, 'stock' => 20]);
    $orange = Product::factory()->create(['name' => 'Jeruk Ponkam', 'slug' => 'jeruk-ponkam', 'price' => 25000, 'stock' => 20]);
    $melon = Product::factory()->create(['name' => 'Melon Golden', 'slug' => 'melon-golden', 'price' => 45000, 'stock' => 20]);
    $durian = Product::factory()->create(['name' => 'Durian Monthong', 'slug' => 'durian-monthong', 'price' => 110000, 'stock' => 20]);

    // 1. Dua pesanan SELESAI (Januari: Rp 150.000, Mei hari ini: Rp 220.000 -> Total Selesai: Rp 370.000)
    $completedJan = Order::factory()->selesai()->create([
        'user_id' => $buyer->id,
        'total_price' => 150000,
        'created_at' => Carbon::create(2026, 1, 12, 9, 0, 0),
    ]);

    $completedMay = Order::factory()->selesai()->create([
        'user_id' => $buyer->id,
        'total_price' => 220000,
        'created_at' => Carbon::create(2026, 5, 15, 8, 15, 0),
    ]);

    // Distribusi kuantitas pada pesanan SELESAI untuk menguji urutan Top 5 (Durian hanya 1 di selesai)
    OrderItem::factory()->create(['order_id' => $completedJan->id, 'product_id' => $mango->id, 'quantity' => 15, 'price' => 30000]);
    OrderItem::factory()->create(['order_id' => $completedJan->id, 'product_id' => $apple->id, 'quantity' => 12, 'price' => 40000]);
    OrderItem::factory()->create(['order_id' => $completedMay->id, 'product_id' => $grape->id, 'quantity' => 9, 'price' => 75000]);
    OrderItem::factory()->create(['order_id' => $completedMay->id, 'product_id' => $orange->id, 'quantity' => 6, 'price' => 25000]);
    OrderItem::factory()->create(['order_id' => $completedMay->id, 'product_id' => $melon->id, 'quantity' => 4, 'price' => 45000]);
    OrderItem::factory()->create(['order_id' => $completedMay->id, 'product_id' => $durian->id, 'quantity' => 1, 'price' => 110000]);

    // 2. Pesanan dengan status selain selesai (menunggu, diproses, dikirim, dibatalkan) -> WAJIB DIABAIKAN dari pendapatan & chart!
    foreach ([
        Order::STATUS_MENUNGGU,
        Order::STATUS_DIPROSES,
        Order::STATUS_DIKIRIM,
        Order::STATUS_DIBATALKAN,
    ] as $ignoredStatus) {
        $ignoredOrder = Order::factory()->create([
            'user_id' => $buyer->id,
            'status' => $ignoredStatus,
            'total_price' => 990000,
            'created_at' => Carbon::create(2026, 5, 15, 9, 45, 0),
        ]);

        OrderItem::factory()->create([
            'order_id' => $ignoredOrder->id,
            'product_id' => $durian->id,
            'quantity' => 50,
            'price' => 110000,
        ]);
    }

    $expectedMonthlyValues = array_fill(0, 12, 0);
    $expectedMonthlyValues[0] = 150000; // Januari
    $expectedMonthlyValues[4] = 220000; // Mei

    Livewire::actingAs($admin)
        ->test(Dashboard::class)
        ->assertViewHas('todayOrdersCount', 5)
        ->assertViewHas('pendingOrdersCount', 1)
        ->assertViewHas('completedRevenueTotal', 370000)
        ->assertViewHas('formattedCompletedRevenue', 'Rp 370.000')
        ->assertViewHas('todayCompletedRevenue', 220000)
        ->assertViewHas('formattedTodayCompletedRevenue', 'Rp 220.000')
        ->assertViewHas('monthlySalesChart', function (array $chart) use ($expectedMonthlyValues): bool {
            return $chart['labels'] === Dashboard::MONTH_LABELS
                && $chart['values'] === $expectedMonthlyValues;
        })
        ->assertViewHas('topProductsChart', function (array $chart): bool {
            return $chart['labels'] === [
                'Mangga Harum Manis',
                'Apel Fuji',
                'Anggur Muscat',
                'Jeruk Ponkam',
                'Melon Golden',
            ] && $chart['values'] === [15, 12, 9, 6, 4];
        })
        ->assertSee('Rp 370.000')
        ->assertSee('Mangga Harum Manis')
        ->assertDontSee('Durian Monthong');

    $this->travelBack();
});

test('daftar peringatan produk berstok menipis di dashboard menampilkan produk aktif dengan stok kurang dari atau sama dengan 5 secara akurat', function () {
    $admin = User::factory()->admin()->create();

    Product::factory()->create([
        'name' => 'Kiwi Habis Total',
        'slug' => 'kiwi-habis-total',
        'stock' => 0,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Stroberi Sisa Dua',
        'slug' => 'stroberi-sisa-dua',
        'stock' => 2,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Alpukat Batas Lima',
        'slug' => 'alpukat-batas-lima',
        'stock' => 5,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Semangka Stok Aman',
        'slug' => 'semangka-stok-aman',
        'stock' => 6,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Pepaya Nonaktif Stok Kecil',
        'slug' => 'pepaya-nonaktif-stok-kecil',
        'stock' => 1,
        'is_active' => false,
    ]);

    Livewire::actingAs($admin)
        ->test(Dashboard::class)
        ->assertViewHas('lowStockCount', 3)
        ->assertSee('Kiwi Habis Total')
        ->assertSee('Habis (Sisa 0)')
        ->assertSee('Stroberi Sisa Dua')
        ->assertSee('Stok Menipis: 2 buah')
        ->assertSee('Alpukat Batas Lima')
        ->assertSee('Stok Menipis: 5 buah')
        ->assertDontSee('Semangka Stok Aman')
        ->assertDontSee('Pepaya Nonaktif Stok Kecil');
});

test('komponen asisten AI Tanya Buah berhasil mengirim pertanyaan ke endpoint Gemini dengan header X-goog-api-key dan menyertakan produk berstok tersedia di payload', function () {
    Http::preventStrayRequests();

    config([
        'services.gemini.api_key' => 'fake-gemini-api-key-123',
        'services.gemini.model' => 'gemini-flash-latest',
    ]);

    Product::factory()->create([
        'name' => 'Jeruk Medan Manis',
        'slug' => 'jeruk-medan-manis',
        'description' => 'Kaya vitamin C segar dari kebun Brastagi.',
        'price' => 28000,
        'stock' => 14,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Leci Import Kosong',
        'slug' => 'leci-import-kosong',
        'price' => 65000,
        'stock' => 0,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Sirsak Arsip Nonaktif',
        'slug' => 'sirsak-arsip-nonaktif',
        'price' => 22000,
        'stock' => 10,
        'is_active' => false,
    ]);

    Http::fake([
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'role' => 'model',
                        'parts' => [
                            [
                                'text' => 'Untuk daya tahan tubuh, kami sangat merekomendasikan **Jeruk Medan Manis** seharga Rp 28.000 yang kaya vitamin C dan stoknya tersedia 14 buah hari ini!',
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeLivewire(FruitAiAssistant::class)
        ->assertSee('Tanya Buah AI')
        ->assertSee('Pertanyaan Cepat:')
        ->assertSee('Toggle pertanyaan cepat');

    $component = Livewire::test(FruitAiAssistant::class)
        ->set('question', 'Buah apa yang bagus untuk daya tahan tubuh?')
        ->call('sendMessage');

    $component
        ->assertHasNoErrors()
        ->assertSet('question', '')
        ->assertSee('Buah apa yang bagus untuk daya tahan tubuh?')
        ->assertSee('Jeruk Medan Manis')
        ->assertSee('Rp 28.000');

    Http::assertSent(function (Request $request): bool {
        $systemText = (string) data_get($request->data(), 'system_instruction.parts.0.text', '');
        $contents = data_get($request->data(), 'contents', []);
        $contentsJson = json_encode($contents) ?: '';

        return $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent'
            && ($request->header('X-goog-api-key')[0] ?? '') === 'fake-gemini-api-key-123'
            && ! str_contains($request->url(), '?key=')
            && is_array($contents)
            && ($contents[0]['role'] ?? null) === 'user'
            && str_contains($systemText, 'Tanya Buah')
            && str_contains($systemText, 'Jeruk Medan Manis')
            && str_contains($systemText, 'Rp 28.000/kg')
            && str_contains($systemText, '14 kg')
            && ! str_contains($systemText, 'Leci Import Kosong')
            && ! str_contains($systemText, 'Sirsak Arsip Nonaktif')
            && str_contains($contentsJson, 'Buah apa yang bagus untuk daya tahan tubuh?');
    });

    $component
        ->call('clearChat')
        ->assertDontSee('sangat merekomendasikan');
});

test('ketika API gagal dengan status 500 atau 429 maupun saat GEMINI_API_KEY kosong asisten AI tidak crash mencatat log warning dan menjawab cerdas sesuai konteks pertanyaan', function () {
    Http::preventStrayRequests();
    Log::spy();

    Product::factory()->create([
        'name' => 'Jeruk Sunkist Segar',
        'slug' => 'jeruk-sunkist-segar',
        'description' => 'Tinggi vitamin C untuk imunitas harian.',
        'price' => 32000,
        'stock' => 15,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Pepaya California',
        'slug' => 'pepaya-california',
        'description' => 'Tinggi serat dan enzim papain untuk pencernaan.',
        'price' => 18000,
        'stock' => 12,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Pisang Cavendish',
        'slug' => 'pisang-cavendish',
        'description' => 'Kaya kalium penambah energi olahraga.',
        'price' => 22000,
        'stock' => 20,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Semangka Merah Manis',
        'slug' => 'semangka-merah-manis',
        'description' => 'Segar berair cocok untuk cuaca panas dan jus.',
        'price' => 25000,
        'stock' => 9,
        'is_active' => true,
    ]);

    // 1. Skenario GEMINI_API_KEY kosong -> Smart Contextual Fallback berjalan untuk setiap konteks pertanyaan
    config([
        'services.gemini.api_key' => '',
        'services.gemini.model' => 'gemini-flash-latest',
    ]);

    // a) Pertanyaan di luar topik buah (coding / politik) -> ditolak sopan
    Livewire::test(FruitAiAssistant::class)
        ->set('question', 'Buatkan coding python untuk pemilu politik')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('khusus membantu menjawab seputar buah-buahan segar');

    // b) Pertanyaan daya tahan tubuh / vitamin C / sariawan
    Livewire::test(FruitAiAssistant::class)
        ->set('question', 'Buah apa yang bagus untuk daya tahan tubuh dan sariawan?')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('Vitamin C')
        ->assertSee('Jeruk Sunkist Segar (Rp 32.000, sisa stok 15 buah)');

    // c) Pertanyaan pencernaan / diet / serat / sembelit
    Livewire::test(FruitAiAssistant::class)
        ->set('question', 'Buah tinggi serat untuk pencernaan dan sembelit saat diet?')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('serat alami')
        ->assertSee('Pepaya California (Rp 18.000, sisa stok 12 buah)');

    // d) Pertanyaan energi / olahraga / mengenyangkan
    Livewire::test(FruitAiAssistant::class)
        ->set('question', 'Rekomendasi buah penambah energi sebelum olahraga yang mengenyangkan?')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('kalium')
        ->assertSee('Pisang Cavendish (Rp 22.000, sisa stok 20 buah)');

    // e) Pertanyaan cuaca hujan / dingin
    Livewire::test(FruitAiAssistant::class)
        ->set('question', 'klo cuacanya hujan, enaknya makan buah apa yaa?')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('cuaca hujan')
        ->assertDontSee('Untuk cuaca panas');

    // f) Pertanyaan cuaca panas / jus / segar / anak-anak
    Livewire::test(FruitAiAssistant::class)
        ->set('question', 'Buah manis segar untuk jus anak saat cuaca panas?')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('kadar air tinggi')
        ->assertSee('Semangka Merah Manis (Rp 25.000, sisa stok 9 buah)');

    // g) Pertanyaan harga murah / stok ready umum
    Livewire::test(FruitAiAssistant::class)
        ->set('question', 'Rekomendasi buah stok ready dengan harga murah?')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('harga terbaik')
        ->assertSee('Pepaya California (Rp 18.000, sisa stok 12 buah)');

    Http::assertNothingSent();

    // 2. Skenario kuota habis (429) & Server Error (500) -> mencatat Log::warning('Gemini API Error') & tetap menjawab cerdas
    config([
        'services.gemini.api_key' => 'valid-test-key',
        'services.gemini.model' => 'gemini-flash-latest',
    ]);

    Http::fake([
        'https://generativelanguage.googleapis.com/v1beta/models/*' => Http::response(
            ['error' => ['code' => 500, 'message' => 'Internal error encountered']],
            500
        ),
    ]);

    Livewire::test(FruitAiAssistant::class)
        ->call('askQuickPrompt', 'Buah apa yang bagus untuk daya tahan tubuh?')
        ->assertHasNoErrors()
        ->assertSee('Vitamin C')
        ->assertSee('Jeruk Sunkist Segar (Rp 32.000, sisa stok 15 buah)')
        ->assertDontSee('Internal error encountered')
        ->set('question', 'Rekomendasi buah segar yang stoknya ready hari ini')
        ->call('sendMessage')
        ->assertHasNoErrors()
        ->assertSee('Pisang Cavendish (Rp 22.000, sisa stok 20 buah)')
        ->assertDontSee('Internal error encountered');

    Log::shouldHaveReceived('warning')
        ->withArgs(fn (string $message, array $context): bool => $message === 'Gemini API Error' && in_array($context['status'] ?? null, [429, 500], true))
        ->atLeast()
        ->twice();
});
