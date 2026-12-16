<?php

namespace App\Services\Ai;

use App\Models\AiMessage;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiRouterService
{
    public const TIER_LITE = 'tier1_lite';
    public const TIER_STANDARD = 'tier2_standard';

    /**
     * Cek pemakaian dan sisa kuota harian per user berdasarkan tabel ai_messages.
     */
    public function getQuotaStatus(User $user): array
    {
        $limits = config('services.ai.daily_limits', []);
        $limit = (int) ($limits[$user->role] ?? 25);

        $used = AiMessage::where('user_id', $user->id)
            ->where('role', 'model')
            ->where('model_tier', '!=', 'tier0_local')
            ->where('created_at', '>=', now()->startOfDay())
            ->count();

        return [
            'used' => $used,
            'limit' => $limit,
            'remaining' => max(0, $limit - $used),
            'exceeded' => $used >= $limit,
        ];
    }

    /**
     * Tentukan tier model AI paling hemat sesuai kompleksitas pertanyaan & intent.
     */
    public function classifyTier(string $message, array $detectedIntents = []): string
    {
        $q = strtolower($message);

        $analyticalIntents = ['compare_majors', 'what_if', 'early_warning'];
        foreach ($analyticalIntents as $intent) {
            if (in_array($intent, $detectedIntents, true)) {
                return self::TIER_STANDARD;
            }
        }

        $complexKeywords = ['bandingkan', 'analisis', 'strategi', 'simulasi', 'ringkasan eksekutif', 'early warning', 'rekomendasi', 'kenapa', 'mengapa'];
        foreach ($complexKeywords as $kw) {
            if (str_contains($q, $kw)) {
                return self::TIER_STANDARD;
            }
        }

        return mb_strlen($message) > 180 ? self::TIER_STANDARD : self::TIER_LITE;
    }

    /**
     * Kirim permintaan ke provider & model sesuai tier dengan fallback otomatis yang hemat kuota.
     */
    public function dispatch(string $tier, string $systemPrompt, string $message, array $history): array
    {
        $groqKey = config('services.groq.api_key');
        $geminiKey = config('services.gemini.api_key');
        $preferred = config('services.ai.provider', 'gemini');

        $isGroqReady = !empty($groqKey) && $groqKey !== 'your_groq_api_key_here';
        $isGeminiReady = !empty($geminiKey) && $geminiKey !== 'your_api_key_here';

        if (!$isGroqReady && !$isGeminiReady) {
            return ['status' => 0, 'error' => 'unconfigured'];
        }

        $maxTokens = ($tier === self::TIER_STANDARD) ? 650 : 450;
        $wasRateLimited = false;

        $providers = ($preferred === 'groq') ? ['groq', 'gemini'] : ['gemini', 'groq'];

        foreach ($providers as $provider) {
            if ($provider === 'groq' && $isGroqReady) {
                $models = $this->getGroqModelsForTier($tier);
                $res = $this->callGroq($groqKey, $models, $systemPrompt, $message, $history, $maxTokens);
                if ($res['status'] === 200) {
                    return $res + ['tier' => $tier];
                }
                if ($res['status'] === 429) {
                    $wasRateLimited = true;
                    Log::warning('Groq API rate limited (429), checking fallback provider.');
                }
            }

            if ($provider === 'gemini' && $isGeminiReady) {
                $models = $this->getGeminiModelsForTier($tier);
                $res = $this->callGemini($geminiKey, $models, $systemPrompt, $message, $history, $maxTokens);
                if ($res['status'] === 200) {
                    return $res + ['tier' => $tier];
                }
                if ($res['status'] === 429) {
                    $wasRateLimited = true;
                    Log::warning('Gemini API rate limited (429), checking fallback provider.');
                }
            }
        }

        return ['status' => $wasRateLimited ? 429 : 503, 'error' => $wasRateLimited ? 'rate_limited' : 'provider_unavailable'];
    }

    /**
     * Kirim gambar + prompt ke Gemini Multimodal (Flash-Lite -> Flash) untuk OCR / verifikasi dokumen.
     */
    public function dispatchVision(string $systemPrompt, string $instruction, string $base64Data, string $mimeType, bool $expectJson = true): array
    {
        $geminiKey = config('services.gemini.api_key');
        if (empty($geminiKey) || $geminiKey === 'your_api_key_here') {
            return ['status' => 0, 'error' => 'unconfigured'];
        }

        $models = $this->getGeminiModelsForTier(self::TIER_LITE);
        $lastStatus = 500;

        foreach ($models as $currentModel) {
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$currentModel}:generateContent?key={$geminiKey}";

            $generationConfig = [
                'temperature' => 0.2,
                'maxOutputTokens' => 500,
            ];
            if ($expectJson) {
                $generationConfig['responseMimeType'] = 'application/json';
            }

            $response = Http::withOptions(['connect_timeout' => 5])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->timeout(25)
                ->post($endpoint, [
                    'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $instruction],
                                [
                                    'inline_data' => [
                                        'mime_type' => $mimeType,
                                        'data' => $base64Data,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'generationConfig' => $generationConfig,
                ]);

            $lastStatus = $response->status();
            if ($lastStatus === 200) {
                $content = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if ($content) {
                    return [
                        'status' => 200,
                        'reply' => trim($content),
                        'provider' => "Google Gemini ({$currentModel})",
                        'tier' => self::TIER_LITE,
                    ];
                }
            }

            if ($lastStatus === 429) {
                return ['status' => 429, 'error' => 'Rate limit exceeded on Gemini'];
            }
            Log::warning("Gemini Vision model {$currentModel} returned status {$lastStatus}");
        }

        return ['status' => $lastStatus, 'error' => 'Gemini Vision call failed'];
    }

    private function getGeminiModelsForTier(string $tier): array
    {
        $lite = config('services.gemini.model', 'gemini-3.5-flash-lite');
        $standard = config('services.gemini.standard_model', 'gemini-3.5-flash');

        return $tier === self::TIER_STANDARD
            ? array_values(array_unique([$standard, $lite, 'gemini-flash-lite-latest']))
            : array_values(array_unique([$lite, $standard, 'gemini-flash-lite-latest']));
    }

    private function getGroqModelsForTier(string $tier): array
    {
        $lite = config('services.groq.lite_model', 'llama-3.1-8b-instant');
        $standard = config('services.groq.model', 'llama-3.3-70b-versatile');

        return $tier === self::TIER_STANDARD
            ? array_values(array_unique([$standard, $lite]))
            : array_values(array_unique([$lite, $standard]));
    }

    private function callGroq(string $apiKey, array $models, string $systemPrompt, string $message, array $history, int $maxTokens): array
    {
        $endpoint = config('services.groq.endpoint', 'https://api.groq.com/openai/v1/chat/completions');

        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach ($history as $turn) {
            if (!empty($turn['text'])) {
                $messages[] = [
                    'role' => ($turn['role'] === 'user') ? 'user' : 'assistant',
                    'content' => (string) $turn['text'],
                ];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        $lastStatus = 500;
        foreach ($models as $currentModel) {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(18)->post($endpoint, [
                'model' => $currentModel,
                'messages' => $messages,
                'temperature' => 0.45,
                'max_tokens' => $maxTokens,
                'top_p' => 0.9,
            ]);

            $lastStatus = $response->status();
            if ($lastStatus === 200) {
                $content = $response->json()['choices'][0]['message']['content'] ?? null;
                if ($content) {
                    return [
                        'status' => 200,
                        'reply' => trim($content),
                        'provider' => "Groq ({$currentModel})",
                    ];
                }
            }

            if ($lastStatus === 429) {
                return ['status' => 429, 'error' => 'Rate limit exceeded on Groq'];
            }
            Log::warning("Groq model {$currentModel} returned status {$lastStatus}");
        }

        return ['status' => $lastStatus, 'error' => 'Groq call failed'];
    }

    private function callGemini(string $apiKey, array $models, string $systemPrompt, string $message, array $history, int $maxTokens): array
    {
        $contents = [];
        foreach ($history as $turn) {
            if (!empty($turn['text'])) {
                $contents[] = [
                    'role' => ($turn['role'] === 'user') ? 'user' : 'model',
                    'parts' => [['text' => (string) $turn['text']]],
                ];
            }
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

        $lastStatus = 500;
        foreach ($models as $currentModel) {
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$currentModel}:generateContent?key={$apiKey}";
            $response = Http::withOptions(['connect_timeout' => 5])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->timeout(20)
                ->post($endpoint, [
                    'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.5,
                        'maxOutputTokens' => $maxTokens,
                        'topP' => 0.9,
                    ],
                ]);

            $lastStatus = $response->status();
            if ($lastStatus === 200) {
                $content = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if ($content) {
                    return [
                        'status' => 200,
                        'reply' => trim($content),
                        'provider' => "Google Gemini ({$currentModel})",
                    ];
                }
            }

            if ($lastStatus === 429) {
                return ['status' => 429, 'error' => 'Rate limit exceeded on Gemini'];
            }
            Log::warning("Gemini model {$currentModel} returned status {$lastStatus}");
        }

        return ['status' => $lastStatus, 'error' => 'Gemini call failed'];
    }
}
