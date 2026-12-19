<?php

namespace App\Services\AI;

interface AIProviderInterface
{
    /**
     * @param  list<array{role: string, content: string}>  $messages
     * @param  array{api_key: string, model: string, temperature: float, max_tokens: int}  $options
     * @return array{
     *     success: bool,
     *     content: string,
     *     provider: string,
     *     model: string,
     *     prompt_tokens: ?int,
     *     completion_tokens: ?int,
     *     error: ?string
     * }
     */
    public function generate(string $systemInstruction, array $messages, array $options): array;

    /**
     * @param  array{api_key: string, model: string}  $options
     * @return array{success: bool, message: string, model: string, latency_ms: int}
     */
    public function testConnection(array $options): array;
}
