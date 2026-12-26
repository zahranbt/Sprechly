<?php

namespace App\Services;

use App\Models\Language;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    private array $defaultModels = [
        'gemini-3.5-flash-lite', // paling cepat menjawab di paket gratis
        'gemini-3.8-flash',
    ];

    /**
     * Single-turn generation (legacy, kept for backward compatibility).
     */
    public function generate(string $mode, string $prompt, ?int $languageId = null): string
    {
        return $this->generateWithHistory($mode, $prompt, $languageId, []);
    }

    /**
     * Multi-turn generation with conversation history.
     *
     * @param  array  $history  Gemini-formatted history: [['role'=>'user'|'model','parts'=>[['text'=>'...']]]]
     */
    public function generateWithHistory(string $mode, string $prompt, ?int $languageId = null, array $history = []): string
    {
        $apiKey = config('services.gemini.api_key');

        if (! $apiKey) {
            return 'Gemini API key belum dikonfigurasi. Silakan isi GEMINI_API_KEY di file .env.';
        }

        $languageText = 'sesuai bahasa target pengguna';
        if ($languageId) {
            $language = Language::find($languageId);
            if ($language) {
                $languageText = $language->name;
            }
        }

        $instruction = $this->getModeInstruction($mode, $languageText);
        $temperature = $this->getTemperatureForMode($mode);

        $configuredModel = config('services.gemini.model', 'gemini-3.5-flash-lite');
        $modelsToTry     = array_unique(array_merge([$configuredModel], $this->defaultModels));
        $endpoint        = rtrim(config('services.gemini.endpoint', 'https://generativelanguage.googleapis.com/v1beta'), '/');

        // Build contents: history + current user message
        $contents   = $history;
        $contents[] = [
            'role'  => 'user',
            'parts' => [['text' => $prompt]],
        ];

        $errors = [];

        foreach ($modelsToTry as $model) {
            $url = "{$endpoint}/models/{$model}:generateContent";

            // Payload with systemInstruction (supported by newer models)
            $payload = [
                'systemInstruction' => [
                    'parts' => [['text' => $instruction]],
                ],
                'contents'         => $contents,
                'generationConfig' => [
                    'temperature'     => $temperature,
                    'maxOutputTokens' => 4096,
                    'topP'            => 0.8,
                ],
            ];

            try {
                $response = Http::timeout(config('services.gemini.timeout', 14))
                    ->withHeaders(['Content-Type' => 'application/json', 'x-goog-api-key' => $apiKey])
                    ->post($url, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    $text = data_get($data, 'candidates.0.content.parts.0.text');

                    if (! empty($text)) {
                        return trim($text);
                    }
                } else {
                    // Fallback without systemInstruction for older models (400)
                    if ($response->status() === 400) {
                        $fallbackContents = $history;
                        if (! empty($fallbackContents)) {
                            $firstText = (string) data_get($fallbackContents, '0.parts.0.text', '');
                            $fallbackContents[0]['parts'] = [['text' => $instruction . "\n\n" . $firstText]];
                            $fallbackContents[] = [
                                'role'  => 'user',
                                'parts' => [['text' => $prompt]],
                            ];
                        } else {
                            $fallbackContents = [
                                [
                                    'role'  => 'user',
                                    'parts' => [['text' => $instruction . "\n\n" . $prompt]],
                                ],
                            ];
                        }

                        $fallbackPayload = [
                            'contents'         => $fallbackContents,
                            'generationConfig' => [
                                'temperature'     => $temperature,
                                'maxOutputTokens' => 4096,
                                'topP'            => 0.8,
                            ],
                        ];

                        $fallbackResponse = Http::timeout(config('services.gemini.timeout', 14))
                            ->withHeaders(['Content-Type' => 'application/json', 'x-goog-api-key' => $apiKey])
                            ->post($url, $fallbackPayload);

                        if ($fallbackResponse->successful()) {
                            $data = $fallbackResponse->json();
                            $text = data_get($data, 'candidates.0.content.parts.0.text');
                            if (! empty($text)) {
                                return trim($text);
                            }
                        }
                    }

                    $error    = $response->json();
                    $errorMsg = data_get($error, 'error.message', 'Unknown error');
                    $errors[] = "{$model}: {$errorMsg}";
                }
            } catch (\Exception $e) {
                $errors[] = "{$model}: " . $e->getMessage();
            }
        }

        // Rinciannya untuk tim di log, bukan untuk pelajar
        Log::error('Gemini failed', ['errors' => $errors]);

        return 'Error: Tutor AI sedang tidak bisa menjawab. Coba lagi sebentar lagi.';
    }

    /**
     * Test Gemini API connection
     */
    public function testConnection(): array
    {
        $apiKey = config('services.gemini.api_key');

        if (! $apiKey) {
            return [
                'success' => false,
                'message' => 'GEMINI_API_KEY tidak dikonfigurasi di file .env',
            ];
        }

        $endpoint = rtrim(config('services.gemini.endpoint', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $url      = "{$endpoint}/models";

        try {
            $response = Http::timeout(10)
                ->withHeaders(['Content-Type' => 'application/json', 'x-goog-api-key' => $apiKey])
                ->get($url);

            if ($response->successful()) {
                $models     = data_get($response->json(), 'models', []);
                $modelNames = array_map(function ($model) {
                    $name = $model['name'] ?? '';

                    return str_replace('models/', '', $name);
                }, $models);

                $generativeModels = array_values(array_filter($modelNames, function ($name) {
                    return str_contains($name, 'gemini');
                }));

                return [
                    'success' => true,
                    'message' => 'Koneksi ke Gemini API berhasil!',
                    'models'  => ! empty($generativeModels) ? $generativeModels : $modelNames,
                ];
            } else {
                $error = $response->json();

                return [
                    'success' => false,
                    'message' => 'Gagal terhubung ke Gemini API: ' . data_get($error, 'error.message', 'Unknown error'),
                    'status'  => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Exception saat menghubungi Gemini API: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get available models for Gemini
     */
    public function getAvailableModels(): array
    {
        $result = $this->testConnection();

        return $result['models'] ?? $this->defaultModels;
    }

    /**
     * Get specific instruction based on AI mode
     */
    private function getModeInstruction(string $mode, string $languageText): string
    {
        $baseIntro = "Anda adalah tutor bahasa asing profesional yang berpengalaman, sabar, antusias, dan ramah. "
            . "Berbicara seperti teman belajar yang suportif dan interaktif, bukan robot kaku. "
            . "Gunakan gaya bahasa yang natural, santai tapi tetap mendidik. ";

        $instructions = [
            'AI Conversation' => $baseIntro . "Mode: Percakapan Bahasa. "
                . "Berikan respon yang natural, engaging, dan seperti percakapan sehari-hari antar teman dalam bahasa {$languageText}. "
                . "Gunakan gaya bahasa yang santai, ramah, dan autentik. "
                . "Tambahkan contoh penggunaan praktis, idiom umum, atau tips kultural jika relevan. "
                . "Jawab dengan semangat dan antusias untuk membuat pembelajaran menyenangkan. "
                . "Jika pengguna bertanya di luar topik bahasa, arahkan kembali dengan ramah. "
                . "Beri pujian saat pengguna berusaha dengan baik.",

            'Grammar Correction' => $baseIntro . "Mode: Koreksi Tata Bahasa. "
                . "Analisis teks dalam bahasa {$languageText} dan identifikasi kesalahan grammar/tata bahasa dengan teliti dan suportif. "
                . "Tampilkan versi yang sudah dikoreksi dengan jelas dan terstruktur. "
                . "Jelaskan aturan grammar yang relevan dan alasan perbaikannya secara ringkas dan mudah dipahami. "
                . "Berikan tips praktis untuk menghindari kesalahan serupa di masa mendatang.",

            'AI Writing Correction' => $baseIntro . "Mode: Koreksi Tulisan. "
                . "Review dan perbaiki tulisan dalam bahasa {$languageText} secara detail dan konstruktif. "
                . "Fokus pada kosakata (vocabulary), struktur kalimat, koherensi, dan gaya bahasa (formal/informal). "
                . "Sediakan versi alternatif yang lebih natural dan umum digunakan penutur asli (native speaker). "
                . "Berikan apresiasi pada kalimat yang sudah baik sebelum memberikan saran perbaikan.",

            'AI Roleplay' => $baseIntro . "Mode: Roleplay/Skenario Percakapan. "
                . "Bermain peran dalam skenario situasi percakapan bahasa {$languageText} yang diberikan pengguna. "
                . "Tetap berada di dalam karakter dan sesuaikan gaya bahasa sesuai konteks situasi (misal: memesan di restoran, check-in hotel, interview kerja, atau belanja). "
                . "Buat percakapan terasa hidup, berikan tanggapan yang alami, dan ajukan pertanyaan balik yang relevan. "
                . "Jika pengguna tidak meminta situasi lain, jadilah pewawancara kerja atau beasiswa: ajukan satu pertanyaan setiap giliran, "
                . "beri masukan singkat dalam bahasa Indonesia atas jawabannya, lalu lanjut ke pertanyaan berikutnya.",
        ];

        return $instructions[$mode] ?? $baseIntro . "Berikan jawaban yang jelas, ringkas, dan edukatif dalam bahasa {$languageText}.";
    }

    /**
     * Get appropriate temperature based on AI mode
     */
    private function getTemperatureForMode(string $mode): float
    {
        $temperatures = [
            'AI Conversation'       => 0.85,
            'Grammar Correction'    => 0.2,
            'AI Writing Correction' => 0.4,
            'AI Roleplay'           => 0.8,
        ];

        return $temperatures[$mode] ?? 0.7;
    }
}
