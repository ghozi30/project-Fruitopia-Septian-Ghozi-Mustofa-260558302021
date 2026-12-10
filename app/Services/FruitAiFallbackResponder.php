<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class FruitAiFallbackResponder
{
    /**
     * Keywords indicating non-fruit topics that Tanya Buah must politely decline.
     *
     * @var list<string>
     */
    protected const OFF_TOPIC_KEYWORDS = [
        'politik',
        'presiden',
        'pemilu',
        'pilkada',
        'partai',
        'menteri',
        'dpr',
        'korupsi',
        'coding',
        'koding',
        'pemrograman',
        'javascript',
        'python',
        'laravel',
        'php',
        'react',
        'html',
        'css',
        'sql',
        'algoritma',
        'matematika',
        'aljabar',
        'integral',
        'trigonometri',
        'persamaan kuadrat',
        'mobile legends',
        'valorant',
        'pubg',
        'genshin',
        'free fire',
        'bitcoin',
        'kripto',
        'crypto',
        'saham',
        'forex',
    ];

    /**
     * Fruit-domain keywords ensuring legitimate fruit questions are never misclassified as off-topic.
     *
     * @var list<string>
     */
    protected const FRUIT_DOMAIN_KEYWORDS = [
        'buah',
        'fruitopia',
        'vitamin',
        'nutrisi',
        'serat',
        'jus',
        'smoothie',
        'salad',
        'rujak',
        'stok',
        'katalog',
        'apel',
        'jeruk',
        'mangga',
        'pisang',
        'anggur',
        'semangka',
        'melon',
        'pepaya',
        'alpukat',
        'stroberi',
        'strawberry',
        'kiwi',
        'nanas',
        'jambu',
        'naga',
        'durian',
        'pir',
        'pear',
        'lemon',
        'kurma',
        'manggis',
        'rambutan',
        'kelengkeng',
        'salak',
    ];

    /**
     * Generate a smart, context-aware Indonesian answer based on keyword intent and live database stock.
     *
     * @param  Collection<int, Product>  $availableProducts
     */
    public function build(string $question, Collection $availableProducts): string
    {
        $normalized = Str::lower(trim($question));

        if ($this->isOffTopicQuestion($normalized)) {
            return 'Halo! Maaf ya, sebagai Tanya Buah (asisten resmi Fruitopia), saya khusus membantu menjawab seputar buah-buahan segar, manfaat nutrisi buah, cara penyimpanan, serta rekomendasi stok buah di katalog Fruitopia. Silakan tanyakan buah atau manfaat kesehatan yang sedang Anda cari ya!';
        }

        if ($this->containsAny($normalized, [
            'daya tahan', 'imun', 'imunitas', 'vitamin c', 'vit c', 'sariawan',
            'flu', 'pilek', 'batuk', 'radikal bebas', 'antioksidan', 'sakit', 'pemulihan',
        ])) {
            $matches = $this->selectPreferredProducts($availableProducts, [
                'jeruk', 'lemon', 'sunkist', 'ponkam', 'kiwi', 'stroberi',
                'strawberry', 'mangga', 'jambu', 'nanas', 'pepaya', 'apel',
            ]);

            $intro = 'Untuk membantu menjaga daya tahan tubuh, meredakan sariawan, dan mempercepat pemulihan, pilihlah buah yang kaya Vitamin C serta antioksidan alami karena berperan penting mendukung kerja sel imun tubuh.';

            if ($matches->isEmpty()) {
                return "{$intro}\n\nBuah terbaik untuk imunitas antara lain Jeruk, Kiwi, Stroberi, Jambu Biji, dan Mangga. Saat ini stok katalog Fruitopia sedang diperbarui—silakan pantau katalog kami secara berkala ya!";
            }

            return "{$intro}\n\nBerdasarkan stok segar di Fruitopia saat ini, berikut rekomendasi terbaik untuk imunitas Anda:\n".$this->formatProductBulletList($matches)."\n\nTips: Konsumsi dalam kondisi segar tanpa tambahan gula berlebih agar kandungan Vitamin C tetap optimal!";
        }

        if ($this->containsAny($normalized, [
            'pencernaan', 'sembelit', 'susah bab', 'bab', 'lambung', 'usus',
            'diet', 'serat', 'fiber', 'berat badan', 'kalori', 'rendah kalori', 'detoks', 'detox', 'kolesterol',
        ])) {
            $matches = $this->selectPreferredProducts($availableProducts, [
                'pepaya', 'pisang', 'apel', 'pir', 'pear', 'alpukat',
                'naga', 'kiwi', 'stroberi', 'strawberry', 'melon',
            ]);

            $intro = 'Untuk melancarkan pencernaan, mengatasi sembelit, maupun mendampingi program diet sehat, utamakan buah tinggi serat alami dan enzim pencernaan yang membantu gerakan usus sekaligus memberi rasa kenyang lebih terkontrol.';

            if ($matches->isEmpty()) {
                return "{$intro}\n\nPilihan terbaik meliputi Pepaya (kaya enzim papain), Pisang, Apel, Alpukat, dan Buah Naga. Saat ini stok segar di katalog kami sedang dalam proses restok harian ya!";
            }

            return "{$intro}\n\nBerikut pilihan buah tinggi serat yang siap dipesan di Fruitopia hari ini:\n".$this->formatProductBulletList($matches)."\n\nTips: Imbangi dengan minum air putih yang cukup agar serat bekerja maksimal di saluran cerna.";
        }

        if ($this->containsAny($normalized, [
            'energi', 'tenaga', 'lemas', 'olahraga', 'gym', 'lari', 'workout',
            'fitness', 'mengenyangkan', 'kenyang', 'sarapan', 'sahur', 'otot', 'kalium',
        ])) {
            $matches = $this->selectPreferredProducts($availableProducts, [
                'pisang', 'alpukat', 'kurma', 'mangga', 'anggur', 'apel', 'kelengkeng',
            ]);

            $intro = 'Untuk sumber energi cepat, pendamping olahraga, atau camilan yang mengenyangkan, pilihlah buah kaya karbohidrat alami, kalium (pencegah kram otot), dan lemak sehat yang menjaga stamina tetap stabil.';

            if ($matches->isEmpty()) {
                return "{$intro}\n\nPisang, Alpukat, Kurma, dan Mangga sangat baik dikonsumsi 30–60 menit sebelum beraktivitas. Saat ini stok buah di katalog Fruitopia sedang disiapkan kembali oleh tim kami!";
            }

            return "{$intro}\n\nRekomendasi buah penambah energi yang tersedia di katalog Fruitopia saat ini:\n".$this->formatProductBulletList($matches);
        }

        if ($this->containsAny($normalized, [
            'hujan', 'dingin', 'gerimis', 'mendung', 'musim hujan', 'hangat', 'menghangatkan',
        ])) {
            $matches = $this->selectPreferredProducts($availableProducts, [
                'pisang', 'jeruk', 'lemon', 'apel', 'pepaya', 'mangga', 'alpukat', 'durian',
            ]);

            $intro = 'Saat cuaca hujan atau udara sedang dingin, tubuh memerlukan asupan vitamin untuk menjaga stamina dan imunitas agar tidak mudah flu. Sangat disarankan mengonsumsi buah kaya Vitamin C atau buah berkarbohidrat yang nikmat disantap di suhu ruang maupun dijadikan olahan hangat (seperti pisang olahan hangat atau jeruk peras hangat).';

            if ($matches->isEmpty()) {
                return "{$intro}\n\nPilihan yang sangat pas meliputi Jeruk, Pisang, Apel, dan Pepaya. Saat ini stok buah segar di katalog Fruitopia sedang dalam proses restok harian ya!";
            }

            return "{$intro}\n\nBerikut rekomendasi buah yang pas untuk menemani suasana cuaca hujan dan ready di Fruitopia:\n".$this->formatProductBulletList($matches)."\n\nTips: Nikmati buah dalam suhu ruang (hindari langsung dari kulkas saat dingin) atau olah menjadi sajian hangat agar tubuh terasa lebih nyaman!";
        }

        if ($this->containsAny($normalized, [
            'panas', 'terik', 'gerah', 'haus', 'dehidrasi', 'segar', 'menyegarkan',
            'berair', 'jus', 'smoothie', 'rujak', 'salad', 'manis', 'anak', 'keluarga',
        ])) {
            $matches = $this->selectPreferredProducts($availableProducts, [
                'semangka', 'melon', 'mangga', 'anggur', 'jeruk', 'stroberi',
                'strawberry', 'nanas', 'kelengkeng', 'pir', 'apel',
            ]);

            $intro = 'Untuk cuaca panas, diolah menjadi jus segar, atau camilan manis favorit anak-anak dan keluarga, buah dengan kadar air tinggi dan rasa manis alami sangat cocok membantu menghidrasi tubuh secara menyegarkan.';

            if ($matches->isEmpty()) {
                return "{$intro}\n\nSemangka, Melon, Mangga, Anggur, dan Jeruk adalah pilihan paling favorit. Saat ini stok panen terbaru sedang diperbarui di katalog Fruitopia ya!";
            }

            return "{$intro}\n\nBerikut buah segar dan manis yang stoknya ready di Fruitopia:\n".$this->formatProductBulletList($matches);
        }

        if ($this->containsAny($normalized, [
            'simpan', 'menyimpan', 'awet', 'tahan lama', 'busuk', 'kulkas', 'memilih', 'matang',
        ])) {
            $storageAdvice = "Berikut tips praktis menyimpan buah agar tetap segar lebih lama:\n"
                ."- Pisahkan buah penghasil gas etilen (seperti Pisang, Alpukat, Mangga matang) dari buah lain agar tidak cepat lewat matang.\n"
                ."- Jangan cuci buah beri atau anggur sebelum disimpan: simpan dalam wadah kering berventilasi di chiller kulkas, lalu cuci sesaat sebelum dimakan.\n"
                .'- Simpan di suhu ruang dulu hingga matang untuk buah utuh seperti Melon, Pepaya, atau Alpukat, baru masukkan ke kulkas setelah matang.';

            if ($availableProducts->isEmpty()) {
                return $storageAdvice;
            }

            $topStock = $availableProducts->take(3);

            return "{$storageAdvice}\n\nNgomong-ngomong, berikut buah pilihan segar yang siap dipesan hari ini:\n".$this->formatProductBulletList($topStock);
        }

        if ($availableProducts->isEmpty()) {
            return 'Saat ini stok buah segar di katalog Fruitopia sedang dalam proses pembaruan panen harian. Silakan pantau kembali halaman katalog kami dalam beberapa saat ya!';
        }

        $isPriceFocused = $this->containsAny($normalized, [
            'murah', 'termurah', 'hemat', 'terjangkau', 'budget', 'ekonomis', 'harga',
        ]);

        /** @var Collection<int, Product> $recommended */
        $recommended = $isPriceFocused
            ? $availableProducts->sortBy('price')->values()->take(4)
            : $availableProducts->sortByDesc('stock')->values()->take(4);

        $heading = $isPriceFocused
            ? 'Berikut daftar buah segar dengan harga terbaik dan paling bersahabat yang stoknya tersedia di Fruitopia hari ini:'
            : 'Berikut rekomendasi buah segar pilihan yang stoknya ready di katalog Fruitopia hari ini:';

        return "{$heading}\n".$this->formatProductBulletList($recommended)."\n\nSeluruh buah disortir segar setiap hari dan dapat dipesan mudah dengan COD (Bayar di Tempat) langsung dari katalog!";
    }

    /**
     * Determine whether the normalized question asks about a non-fruit topic.
     */
    protected function isOffTopicQuestion(string $normalizedQuestion): bool
    {
        if ($normalizedQuestion === '') {
            return false;
        }

        $mentionsOffTopic = false;

        foreach (self::OFF_TOPIC_KEYWORDS as $keyword) {
            if (preg_match('/\b'.preg_quote($keyword, '/').'\b/u', $normalizedQuestion) === 1) {
                $mentionsOffTopic = true;
                break;
            }
        }

        if (! $mentionsOffTopic) {
            return false;
        }

        foreach (self::FRUIT_DOMAIN_KEYWORDS as $fruitWord) {
            if (str_contains($normalizedQuestion, $fruitWord)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check whether the normalized text contains at least one of the given keywords.
     *
     * @param  list<string>  $keywords
     */
    protected function containsAny(string $normalizedText, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (str_contains($normalizedText, $keyword)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Select up to $limit in-stock products prioritizing preferred fruit keywords, supplemented by available stock if needed.
     *
     * @param  Collection<int, Product>  $availableProducts
     * @param  list<string>  $preferredKeywords
     * @return Collection<int, Product>
     */
    protected function selectPreferredProducts(Collection $availableProducts, array $preferredKeywords, int $limit = 3): Collection
    {
        if ($availableProducts->isEmpty()) {
            return $availableProducts;
        }

        /** @var Collection<int, Product> $prioritized */
        $prioritized = new Collection;

        foreach ($preferredKeywords as $keyword) {
            foreach ($availableProducts as $product) {
                if ($prioritized->contains(fn (Product $picked): bool => $picked->name === $product->name)) {
                    continue;
                }

                $haystack = Str::lower($product->name.' '.$product->description);

                if (str_contains($haystack, $keyword)) {
                    $prioritized->push($product);

                    if ($prioritized->count() >= $limit) {
                        return $prioritized;
                    }
                }
            }
        }

        if ($prioritized->isEmpty()) {
            return $availableProducts->take($limit);
        }

        return $prioritized;
    }

    /**
     * Format a collection of products into a readable bulleted recommendation list with Rupiah price and remaining stock.
     *
     * @param  Collection<int, Product>  $products
     */
    protected function formatProductBulletList(Collection $products): string
    {
        return $products
            ->map(function (Product $product): string {
                $formattedPrice = $this->formatRupiah((int) $product->price);

                return "- {$product->name} ({$formattedPrice}, sisa stok {$product->stock} buah)";
            })
            ->implode("\n");
    }

    /**
     * Format an integer Rupiah amount.
     */
    protected function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
