<?php

namespace App\Livewire\Storefront;

use App\Services\FruitAiAssistantService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\On;
use Livewire\Component;

class FruitAiAssistant extends Component
{
    public const SESSION_KEY = 'fruit_ai_messages';

    /**
     * Quick-prompt suggestions shown inside the Tanya Buah chat window.
     *
     * @var list<string>
     */
    public const QUICK_PROMPTS = [
        'Buah apa yang bagus untuk daya tahan tubuh?',
        'Rekomendasi buah segar yang stoknya ready hari ini',
        'Tips menyimpan buah agar tetap segar lebih lama',
    ];

    public bool $isOpen = false;

    public string $question = '';

    /**
     * Chat transcript stored in component state & mirrored to session.
     *
     * @var list<array{role: string, content: string, time: string, is_fallback?: bool}>
     */
    public array $messages = [];

    /**
     * Hydrate conversation history from session or seed the friendly welcome greeting.
     */
    public function mount(): void
    {
        /** @var mixed $storedMessages */
        $storedMessages = session(self::SESSION_KEY);

        if (is_array($storedMessages) && $storedMessages !== []) {
            $this->messages = $storedMessages;

            return;
        }

        $this->messages = [$this->initialGreetingMessage()];
    }

    /**
     * Open the floating AI assistant window when triggered from anywhere on the storefront.
     */
    #[On('open-fruit-ai')]
    public function openChat(): void
    {
        $this->isOpen = true;
    }

    /**
     * Toggle the floating AI chat window open or closed.
     */
    public function toggleChat(): void
    {
        $this->isOpen = ! $this->isOpen;
    }

    /**
     * Close the floating AI chat window.
     */
    public function closeChat(): void
    {
        $this->isOpen = false;
    }

    /**
     * Immediately submit one of the preset quick-prompt questions.
     */
    public function askQuickPrompt(string $prompt, FruitAiAssistantService $aiService): void
    {
        $this->isOpen = true;
        $this->question = $prompt;

        $this->sendMessage($aiService);
    }

    /**
     * Validate the user's question, query Gemini via FruitAiAssistantService, and append the reply.
     */
    public function sendMessage(FruitAiAssistantService $aiService, ?string $incomingQuestion = null): void
    {
        $this->resetErrorBag();
        $this->isOpen = true;

        if ($incomingQuestion !== null) {
            $this->question = $incomingQuestion;
        }

        $validated = $this->validate(
            [
                'question' => ['required', 'string', 'max:500'],
            ],
            [
                'question.required' => 'Silakan tulis pertanyaan seputar buah terlebih dahulu.',
                'question.max' => 'Pertanyaan maksimal 500 karakter.',
            ],
        );

        $userQuestion = trim($validated['question']);

        $rateLimitKey = 'fruit-ai:'.(Auth::check() ? 'user:'.Auth::id() : 'ip:'.request()->ip());

        if (RateLimiter::tooManyAttempts($rateLimitKey, 12)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            $this->addError('question', "Terlalu banyak pertanyaan dalam satu menit. Silakan coba lagi dalam {$seconds} detik.");

            return;
        }

        RateLimiter::hit($rateLimitKey, 60);

        $historyBeforeQuestion = $this->messages;

        $this->question = '';

        $this->messages[] = [
            'role' => 'user',
            'content' => $userQuestion,
            'time' => now()->format('H:i'),
        ];

        $result = $aiService->ask($userQuestion, $historyBeforeQuestion);

        $this->messages[] = [
            'role' => 'assistant',
            'content' => $result['reply'],
            'time' => now()->format('H:i'),
            'is_fallback' => $result['is_fallback'],
        ];

        $this->messages = array_values(array_slice($this->messages, -20));

        session()->put(self::SESSION_KEY, $this->messages);

        $this->dispatch('fruit-ai-responded');
    }

    /**
     * Clear the conversation transcript back to the initial welcome message.
     */
    public function clearChat(): void
    {
        $this->resetErrorBag();
        $this->question = '';
        $this->messages = [$this->initialGreetingMessage()];

        session()->forget(self::SESSION_KEY);
    }

    /**
     * Render the Fresh Market floating AI chat widget.
     */
    public function render(): View
    {
        return view('livewire.storefront.fruit-ai-assistant');
    }

    /**
     * Build the default friendly welcome greeting from Tanya Buah.
     *
     * @return array{role: string, content: string, time: string}
     */
    protected function initialGreetingMessage(): array
    {
        return [
            'role' => 'assistant',
            'content' => 'Halo! Saya Tanya Buah, asisten AI segar dari Fruitopia. Mau cari buah kaya vitamin, tips menyimpan buah, atau rekomendasi stok segar hari ini? Tanyakan saja ya!',
            'time' => now()->format('H:i'),
        ];
    }
}
