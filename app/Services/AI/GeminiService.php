<?php

namespace App\Services\AI;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Throwable;

class GeminiService implements AIProviderInterface
{
    public function generate(string $systemInstruction, array $messages, array $options): array
    {
        $apiKey = trim((string) ($options['api_key'] ?? ''));
        $model = trim((string) ($options['model'] ?? config('services.gemini.model', 'gemini-2.5-flash')));
        $temperature = (float) ($options['temperature'] ?? 0.7);
        $maxTokens = (int) ($options['max_tokens'] ?? 2048);

        if ($apiKey === '') {
            return [
                'success' => false,
                'content' => '',
                'provider' => 'gemini',
                'model' => $model,
                'prompt_tokens' => null,
                'completion_tokens' => null,
                'error' => 'API Key Google Gemini belum dikonfigurasi.',
            ];
        }

        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $endpoint = sprintf('%s/models/%s:generateContent', $baseUrl, urlencode($model));

        $contents = [];
        foreach ($messages as $message) {
            $contents[] = [
                'role' => $message['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => (string) $message['content']]],
            ];
        }

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $systemInstruction]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => max(0.0, min(2.0, $temperature)),
                'maxOutputTokens' => max(256, min(8192, $maxTokens)),
            ],
        ];

        try {
            $response = Http::connectTimeout(8)
                ->timeout(45)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => $apiKey,
                ])
                ->post($endpoint, $payload);

            if (! $response->successful()) {
                $apiError = data_get($response->json(), 'error.message')
                    ?? 'Permintaan ke Google Gemini gagal (HTTP '.$response->status().').';

                logger()->warning('Gemini API request failed', [
                    'status' => $response->status(),
                    'model' => $model,
                    'error' => $apiError,
                ]);

                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'gemini',
                    'model' => $model,
                    'prompt_tokens' => null,
                    'completion_tokens' => null,
                    'error' => $this->friendlyError($response->status(), (string) $apiError),
                ];
            }

            $json = $response->json();
            $parts = data_get($json, 'candidates.0.content.parts', []);
            $text = collect($parts)
                ->pluck('text')
                ->filter()
                ->implode("\n");

            if (trim($text) === '') {
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'gemini',
                    'model' => $model,
                    'prompt_tokens' => data_get($json, 'usageMetadata.promptTokenCount'),
                    'completion_tokens' => data_get($json, 'usageMetadata.candidatesTokenCount'),
                    'error' => 'Google Gemini tidak mengembalikan teks jawaban. Coba perjelas instruksi Anda.',
                ];
            }

            return [
                'success' => true,
                'content' => trim($text),
                'provider' => 'gemini',
                'model' => $model,
                'prompt_tokens' => data_get($json, 'usageMetadata.promptTokenCount'),
                'completion_tokens' => data_get($json, 'usageMetadata.candidatesTokenCount'),
                'error' => null,
            ];
        } catch (ConnectionException $e) {
            logger()->error('Gemini API connection error', ['message' => $e->getMessage()]);

            return [
                'success' => false,
                'content' => '',
                'provider' => 'gemini',
                'model' => $model,
                'prompt_tokens' => null,
                'completion_tokens' => null,
                'error' => 'Koneksi ke server Google Gemini gagal atau habis waktu (timeout). Periksa koneksi internet Anda.',
            ];
        } catch (Throwable $e) {
            logger()->error('Gemini API unexpected error', ['message' => $e->getMessage()]);

            return [
                'success' => false,
                'content' => '',
                'provider' => 'gemini',
                'model' => $model,
                'prompt_tokens' => null,
                'completion_tokens' => null,
                'error' => 'Terjadi kendala saat menghubungi Google Gemini: '.$e->getMessage(),
            ];
        }
    }

    public function testConnection(array $options): array
    {
        $started = microtime(true);
        $result = $this->generate(
            'Anda adalah asisten uji koneksi. Jawab singkat dalam bahasa Indonesia: "Koneksi Google Gemini berhasil."',
            [['role' => 'user', 'content' => 'Uji koneksi AI OFFICE MARKETING.']],
            [
                'api_key' => $options['api_key'] ?? '',
                'model' => $options['model'] ?? config('services.gemini.model', 'gemini-2.5-flash'),
                'temperature' => 0.2,
                'max_tokens' => 64,
            ]
        );

        $latency = (int) round((microtime(true) - $started) * 1000);

        return [
            'success' => $result['success'],
            'message' => $result['success']
                ? 'Koneksi ke Google Gemini ('.$result['model'].') berhasil!'
                : ($result['error'] ?? 'Koneksi gagal.'),
            'model' => $result['model'],
            'latency_ms' => $latency,
        ];
    }

    private function friendlyError(int $status, string $rawError): string
    {
        return match ($status) {
            400 => 'Permintaan ke Google Gemini tidak valid (400). Periksa nama model atau isi instruksi. Detail: '.$rawError,
            401, 403 => 'API Key Google Gemini ditolak ('.$status.'). Pastikan API Key dari Google AI Studio benar dan aktif.',
            404 => 'Model Google Gemini tidak ditemukan (404). Ubah nama model di Pengaturan AI sesuai model yang tersedia pada akun Anda.',
            429 => 'Batas kuota permintaan Google Gemini tercapai (429). Tunggu beberapa saat lalu coba lagi.',
            default => 'Layanan Google Gemini sedang mengalami gangguan (HTTP '.$status.'): '.$rawError,
        };
    }
}
