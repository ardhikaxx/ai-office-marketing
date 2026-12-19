<?php

namespace App\Services\AI;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Throwable;

class ClaudeService implements AIProviderInterface
{
    public function generate(string $systemInstruction, array $messages, array $options): array
    {
        $apiKey = trim((string) ($options['api_key'] ?? ''));
        $model = trim((string) ($options['model'] ?? config('services.claude.model', 'claude-sonnet-4-20250514')));
        $temperature = (float) ($options['temperature'] ?? 0.7);
        $maxTokens = (int) ($options['max_tokens'] ?? 2048);

        if ($apiKey === '') {
            return [
                'success' => false,
                'content' => '',
                'provider' => 'claude',
                'model' => $model,
                'prompt_tokens' => null,
                'completion_tokens' => null,
                'error' => 'API Key Anthropic Claude belum dikonfigurasi.',
            ];
        }

        $baseUrl = rtrim((string) config('services.claude.base_url', 'https://api.anthropic.com/v1'), '/');
        $endpoint = $baseUrl.'/messages';
        $version = (string) config('services.claude.version', '2023-06-01');

        $formattedMessages = [];
        foreach ($messages as $message) {
            $formattedMessages[] = [
                'role' => $message['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => (string) $message['content'],
            ];
        }

        $payload = [
            'model' => $model,
            'max_tokens' => max(256, min(8192, $maxTokens)),
            'temperature' => max(0.0, min(1.0, $temperature)),
            'system' => $systemInstruction,
            'messages' => $formattedMessages,
        ];

        try {
            $response = Http::connectTimeout(8)
                ->timeout(45)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'x-api-key' => $apiKey,
                    'anthropic-version' => $version,
                ])
                ->post($endpoint, $payload);

            if (! $response->successful()) {
                $apiError = data_get($response->json(), 'error.message')
                    ?? 'Permintaan ke Anthropic Claude gagal (HTTP '.$response->status().').';

                logger()->warning('Claude API request failed', [
                    'status' => $response->status(),
                    'model' => $model,
                    'error' => $apiError,
                ]);

                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'claude',
                    'model' => $model,
                    'prompt_tokens' => null,
                    'completion_tokens' => null,
                    'error' => $this->friendlyError($response->status(), (string) $apiError),
                ];
            }

            $json = $response->json();
            $blocks = data_get($json, 'content', []);
            $text = collect($blocks)
                ->where('type', 'text')
                ->pluck('text')
                ->filter()
                ->implode("\n");

            if (trim($text) === '') {
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'claude',
                    'model' => $model,
                    'prompt_tokens' => data_get($json, 'usage.input_tokens'),
                    'completion_tokens' => data_get($json, 'usage.output_tokens'),
                    'error' => 'Anthropic Claude tidak mengembalikan teks jawaban.',
                ];
            }

            return [
                'success' => true,
                'content' => trim($text),
                'provider' => 'claude',
                'model' => $model,
                'prompt_tokens' => data_get($json, 'usage.input_tokens'),
                'completion_tokens' => data_get($json, 'usage.output_tokens'),
                'error' => null,
            ];
        } catch (ConnectionException $e) {
            logger()->error('Claude API connection error', ['message' => $e->getMessage()]);

            return [
                'success' => false,
                'content' => '',
                'provider' => 'claude',
                'model' => $model,
                'prompt_tokens' => null,
                'completion_tokens' => null,
                'error' => 'Koneksi ke server Anthropic Claude gagal atau timeout.',
            ];
        } catch (Throwable $e) {
            logger()->error('Claude API unexpected error', ['message' => $e->getMessage()]);

            return [
                'success' => false,
                'content' => '',
                'provider' => 'claude',
                'model' => $model,
                'prompt_tokens' => null,
                'completion_tokens' => null,
                'error' => 'Terjadi kendala saat menghubungi Anthropic Claude: '.$e->getMessage(),
            ];
        }
    }

    public function testConnection(array $options): array
    {
        $started = microtime(true);
        $result = $this->generate(
            'Anda adalah asisten uji koneksi. Jawab singkat dalam bahasa Indonesia: "Koneksi Anthropic Claude berhasil."',
            [['role' => 'user', 'content' => 'Uji koneksi AI OFFICE MARKETING.']],
            [
                'api_key' => $options['api_key'] ?? '',
                'model' => $options['model'] ?? config('services.claude.model', 'claude-sonnet-4-20250514'),
                'temperature' => 0.2,
                'max_tokens' => 64,
            ]
        );

        $latency = (int) round((microtime(true) - $started) * 1000);

        return [
            'success' => $result['success'],
            'message' => $result['success']
                ? 'Koneksi ke Anthropic Claude ('.$result['model'].') berhasil!'
                : ($result['error'] ?? 'Koneksi gagal.'),
            'model' => $result['model'],
            'latency_ms' => $latency,
        ];
    }

    private function friendlyError(int $status, string $rawError): string
    {
        return match ($status) {
            400 => 'Permintaan ke Anthropic Claude tidak valid (400). Detail: '.$rawError,
            401, 403 => 'API Key Anthropic Claude tidak valid atau tidak memiliki izin ('.$status.').',
            404 => 'Model Claude tidak ditemukan (404). Sesuaikan nama model di Pengaturan AI.',
            429 => 'Batas kuota Anthropic Claude tercapai (429). Silakan coba beberapa saat lagi.',
            default => 'Layanan Anthropic Claude sedang bermasalah (HTTP '.$status.'): '.$rawError,
        };
    }
}
