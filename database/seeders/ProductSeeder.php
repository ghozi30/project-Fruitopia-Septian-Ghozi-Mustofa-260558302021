<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // 9 Produk Stok Normal (15 - 50)
            [
                'name' => 'Apel Fuji',
                'description' => 'Apel Fuji premium dengan tekstur renyah, rasa manis segar, dan kaya akan antioksidan.',
                'price' => 38000,
                'stock' => 35,
                'unit' => 'kg',
                'image' => 'products/apel-fuji.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Mangga Harum Manis',
                'description' => 'Mangga lokal pilihan dari Probolinggo dengan aroma harum khas, daging tebal, dan rasa manis legit.',
                'price' => 28000,
                'stock' => 40,
                'unit' => 'kg',
                'image' => 'products/mangga-harum-manis.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Jeruk Ponkam',
                'description' => 'Jeruk Ponkam manis berair melimpah, mudah dikupas, dan kaya akan vitamin C alami.',
                'price' => 32000,
                'stock' => 25,
                'unit' => 'kg',
                'image' => 'products/jeruk-ponkam.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Pisang Cavendish',
                'description' => 'Pisang Cavendish matang alami dengan kulit kuning mulus, rasa manis lembut, cocok untuk sarapan sehat.',
                'price' => 22000,
                'stock' => 50,
                'unit' => 'sisir',
                'image' => 'products/pisang-cavendish.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Anggur Red Globe',
                'description' => 'Anggur merah segar dengan butiran besar, tekstur renyah manis dan sedikit rasa asam yang menyegarkan.',
                'price' => 65000,
                'stock' => 20,
                'unit' => 'kg',
                'image' => 'products/anggur-red-globe.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Semangka Tanpa Biji',
                'description' => 'Semangka merah segar tanpa biji dengan kandungan air tinggi, manis alami dan sangat menyegarkan.',
                'price' => 35000,
                'stock' => 15,
                'unit' => 'buah',
                'image' => 'products/semangka-tanpa-biji.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Alpukat Mentega',
                'description' => 'Alpukat Mentega super legit, daging tebal berwarna kuning keemasan tanpa serat, gurih dan kaya nutrisi.',
                'price' => 42000,
                'stock' => 30,
                'unit' => 'kg',
                'image' => 'products/alpukat-mentega.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Stroberi Ciwidey',
                'description' => 'Stroberi segar dipetik langsung dari kebun Ciwidey, aroma semerbak dengan rasa manis segar menggugah selera.',
                'price' => 45000,
                'stock' => 18,
                'unit' => 'pack',
                'image' => 'products/stroberi-ciwidey.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Durian Monthong',
                'description' => 'Durian Monthong kupas pilihan dengan daging buah super tebal, creamy, legit, dan aroma khas yang menggoda.',
                'price' => 125000,
                'stock' => 15,
                'unit' => 'pack',
                'image' => 'products/durian-monthong.jpg',
                'is_active' => true,
            ],

            // 2 Produk Stok Menipis (2 - 4)
            [
                'name' => 'Melon Golden',
                'description' => 'Melon berkulit kuning keemasan dengan daging buah renyah, manis segar, dan aroma harum semerbak.',
                'price' => 48000,
                'stock' => 3,
                'unit' => 'buah',
                'image' => 'products/melon-golden.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Naga Merah',
                'description' => 'Buah naga merah segar dengan warna merah pekat eksotis, manis alami dan kaya serat untuk kesehatan pencernaan.',
                'price' => 26000,
                'stock' => 2,
                'unit' => 'kg',
                'image' => 'products/naga-merah.jpg',
                'is_active' => true,
            ],

            // 1 Produk Stok Habis (0)
            [
                'name' => 'Kiwi Zespri',
                'description' => 'Kiwi hijau import berkualitas tinggi dari New Zealand dengan rasa manis asam menyegarkan dan vitamin C tinggi.',
                'price' => 58000,
                'stock' => 0,
                'unit' => 'pack',
                'image' => 'products/kiwi-zespri.jpg',
                'is_active' => true,
            ],
        ];

        $this->ensureBundledImagesExistOnPublicDisk($products);

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'slug' => Str::slug($item['name']),
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'unit' => $item['unit'],
                    'image' => $item['image'],
                    'is_active' => $item['is_active'],
                ]
            );
        }
    }

    /**
     * Copy bundled fruit photos from public/images/products into the public storage disk when missing.
     *
     * @param  list<array{name: string, description: string, price: int, stock: int, image: string, is_active: bool}>  $products
     */
    protected function ensureBundledImagesExistOnPublicDisk(array $products): void
    {
        $disk = Storage::disk('public');
        $imagePaths = array_unique([
            Product::DEFAULT_IMAGE,
            ...array_column($products, 'image'),
        ]);

        foreach ($imagePaths as $imagePath) {
            if (! $disk->exists($imagePath)) {
                $bundledSourcePath = public_path('images/'.$imagePath);

                if (File::isFile($bundledSourcePath)) {
                    $disk->put($imagePath, File::get($bundledSourcePath));
                }
            }

            $webpPath = preg_replace('/\.(jpe?g|png)$/i', '.webp', (string) $imagePath);
            if ($webpPath && $webpPath !== $imagePath && ! $disk->exists($webpPath)) {
                $bundledWebpPath = public_path('images/'.$webpPath);

                if (File::isFile($bundledWebpPath)) {
                    $disk->put($webpPath, File::get($bundledWebpPath));
                }
            }
        }
    }
}
