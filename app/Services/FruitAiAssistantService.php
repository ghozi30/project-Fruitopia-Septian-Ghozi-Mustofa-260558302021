<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class FruitAiAssistantService
{
    public function __construct(
        protected ?FruitAiFallbackResponder $fallbackResponder = null,
    ) {}

    /**
     * Send a user's question to Google Gemini with live catalog context and smart contextual fallback.
     *
     * @param  list<array{role: string, content: string, time?: string, is_fallback?: bool}>  $conversationHistory
     * @return array{reply: string, is_fallback: bool}
     */
    public function ask(string $question, array $conversationHistory = []): array
    {
        /** @var Collection<int, Product> $availableProducts */
        $availableProducts = Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderByDesc('stock')
            ->orderBy('name')
            ->get(['name', 'price', 'stock', 'description']);

        $apiKey = trim((string) config('services.gemini.api_key', ''));
        $configuredModel = trim((string) config('services.gemini.model', 'gemini-flash-latest')) ?: 'gemini-flash-latest';

        if ($apiKey === '') {
            return [
                'reply' => $this->buildSmartContextualFallback($question, $availableProducts),
                'is_fallback' => true,
            ];
        }

        /** @var list<string> $candidateModels */
        $candidateModels = array_values(array_unique(array_filter([
            $configuredModel,
            'gemini-flash-latest',
            'gemini-flash-lite-latest',
        ])));

        $payload = [
            'system_instruction' => [
                'parts' => [
                    [
                        'text' => $this->buildSystemInstruction($availableProducts),
                    ],
                ],
            ],
            'contents' => $this->buildConversationContents($question, $conversationHistory),
            'generationConfig' => [
                'temperature' => 0.6,
                'maxOutputTokens' => 2048,
            ],
        ];

        $startedAt = microtime(true);

        foreach ($candidateModels as $model) {
            if ((microtime(true) - $startedAt) >= 14.0) {
                break;
            }

            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

            try {
                $pendingRequest = Http::connectTimeout(3)
                    ->timeout(8)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'X-goog-api-key' => $apiKey,
                    ]);

                if (app()->environment('local', 'testing')) {
                    $pendingRequest = $pendingRequest->withoutVerifying();
                }

                $response = $pendingRequest->post($endpoint, $payload);

                if ($response->successful()) {
                    $replyText = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));

                    if ($replyText === '') {
                        $parts = data_get($response->json(), 'candidates.0.content.parts', []);

                        $replyText = trim(
                            collect(is_array($parts) ? $parts : [])
                                ->pluck('text')
                                ->filter(fn (mixed $text): bool => is_string($text) && trim($text) !== '')
                                ->implode("\n")
                        );
                    }

                    if ($replyText !== '') {
                        return [
                            'reply' => $replyText,
                            'is_fallback' => false,
                        ];
                    }

                    Log::warning('Gemini API Error', [
                        'status' => $response->status(),
                        'model' => $model,
                        'error' => 'Empty candidate text returned by Gemini.',
                        'finish_reason' => data_get($response->json(), 'candidates.0.finishReason'),
                    ]);
                } else {
                    Log::warning('Gemini API Error', [
                        'status' => $response->status(),
                        'model' => $model,
                        'error' => $this->redactApiKey((string) data_get($response->json(), 'error.message', $response->body()), $apiKey),
                    ]);
                }
            } catch (Throwable $exception) {
                Log::warning('Gemini API Error', [
                    'model' => $model,
                    'exception' => $exception::class,
                    'message' => $this->redactApiKey($exception->getMessage(), $apiKey),
                ]);
            }
        }

        return [
            'reply' => $this->buildSmartContextualFallback($question, $availableProducts),
            'is_fallback' => true,
        ];
    }

    /**
     * Build the strict system instruction embedding role, topic guardrails, and live in-stock Fruitopia fruits.
     *
     * @param  Collection<int, Product>  $availableProducts
     */
    public function buildSystemInstruction(Collection $availableProducts): string
    {
        if ($availableProducts->isEmpty()) {
            $catalogContext = '- Saat ini stok buah segar di katalog Fruitopia sedang kosong / dalam proses restok harian.';
        } else {
            $catalogContext = $availableProducts
                ->map(function (Product $product): string {
                    $formattedPrice = $this->formatRupiah((int) $product->price);
                    $unit = $product->unitLabel();
                    $shortDescription = trim((string) $product->description);

                    return "- {$product->name} | Harga: {$formattedPrice}/{$unit} | Sisa Stok: {$product->stock} {$unit} | Deskripsi: {$shortDescription}";
                })
                ->implode("\n");
        }

        return <<<PROMPT
Kamu adalah "Tanya Buah", asisten AI nutrisi & belanja resmi toko buah segar online **Fruitopia** (bertema Fresh Market dengan pembayaran COD / Bayar di Tempat).

ATURAN WAJIB YANG HARUS DIIKUTI:
1. Gaya Bahasa: Gunakan Bahasa Indonesia yang ramah, hangat, sopan, komunikatif, dan langsung menjawab pertanyaan spesifik pengguna secara ringkas dan solutif.
2. Batasan Topik Ketat: Kamu HANYA boleh menjawab pertanyaan seputar buah-buahan, kandungan gizi & manfaat kesehatan buah, musim buah, cara memilih/menyimpan/mengolah buah, serta rekomendasi produk buah di Fruitopia.
3. Penolakan di Luar Topik: Jika pengguna bertanya di luar topik buah-buahan (seperti politik, pemrograman/coding, matematika umum, game, atau topik umum lainnya), tolak dengan sopan dan arahkan kembali ke topik buah segar.
4. Rekomendasi Relevan Sesuai Kondisi:
   - Jika pengguna bertanya tentang suasana cuaca hujan / dingin / mendung: rekomendasikan buah kaya Vitamin C untuk menjaga imun agar tidak mudah flu, atau buah berkarbohidrat/berkalori yang nikmat disantap bersuhu ruang maupun diolah hangat (seperti pisang olahan hangat atau jeruk peras hangat).
   - Jika pengguna bertanya tentang cuaca panas / terik / dehidrasi: rekomendasikan buah kaya air dan manis menyegarkan (seperti semangka, melon, jeruk dingin).
   - Jika bertanya tentang diet / pencernaan / sembelit: rekomendasikan buah tinggi serat alami dan enzim pencernaan (seperti pepaya, apel, pir, pisang).
   - Jika bertanya tentang energi / olahraga / sarapan: rekomendasikan buah penambah energi alami (seperti pisang cavendish, alpukat, kurma).
5. Prioritas Stok Tersedia: Selalu utamakan merekomendasikan buah yang benar-benar sesuai dengan kebutuhan pertanyaan pengguna dari daftar stok aktif Fruitopia berikut beserta harga Rupiah dan sisa stoknya:

DAFTAR BUAH TERSEDIA DI FRUITOPIA SAAT INI:
{$catalogContext}
PROMPT;
    }

    /**
     * Generate a smart, context-aware Indonesian answer based on keyword intent and live database stock.
     *
     * @param  Collection<int, Product>  $availableProducts
     */
    public function buildSmartContextualFallback(string $question, Collection $availableProducts): string
    {
        return ($this->fallbackResponder ?? new FruitAiFallbackResponder)->build($question, $availableProducts);
    }

    /**
     * Build Gemini's multi-turn contents payload ensuring the first turn has role "user" and roles strictly alternate.
     *
     * @param  list<array{role: string, content: string, time?: string, is_fallback?: bool}>  $conversationHistory
     * @return list<array{role: string, parts: list<array{text: string}>}>
     */
    protected function buildConversationContents(string $question, array $conversationHistory): array
    {
        /** @var list<array{role: string, parts: list<array{text: string}>}> $contents */
        $contents = [];

        $recentHistory = array_slice($conversationHistory, -6);

        foreach ($recentHistory as $entry) {
            if (($entry['is_fallback'] ?? false) === true) {
                continue;
            }

            $text = trim((string) ($entry['content'] ?? ''));

            if ($text === '') {
                continue;
            }

            $geminiRole = ($entry['role'] ?? 'user') === 'assistant' ? 'model' : 'user';

            // Gemini API requires the first message in contents[] to have role "user"
            if ($contents === [] && $geminiRole !== 'user') {
                continue;
            }

            // Merge consecutive turns of the same role to satisfy strict user/model alternation
            $lastIndex = count($contents) - 1;
            if ($lastIndex >= 0 && $contents[$lastIndex]['role'] === $geminiRole) {
                $contents[$lastIndex]['parts'][0]['text'] .= "\n".$text;

                continue;
            }

            $contents[] = [
                'role' => $geminiRole,
                'parts' => [
                    ['text' => $text],
                ],
            ];
        }

        $trimmedQuestion = trim($question);
        $lastIndex = count($contents) - 1;

        if ($lastIndex >= 0 && $contents[$lastIndex]['role'] === 'user') {
            $contents[$lastIndex]['parts'][0]['text'] .= "\n".$trimmedQuestion;
        } else {
            $contents[] = [
                'role' => 'user',
                'parts' => [
                    ['text' => $trimmedQuestion],
                ],
            ];
        }

        return $contents;
    }

    /**
     * Format an integer Rupiah amount.
     */
    protected function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /**
     * Strip the raw Gemini API key from error strings before writing to application logs.
     */
    protected function redactApiKey(string $text, string $apiKey): string
    {
        if ($apiKey === '') {
            return $text;
        }

        return str_replace($apiKey, '[REDACTED]', $text);
    }
}
