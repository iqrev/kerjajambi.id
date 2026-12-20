<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiProvider implements AiProviderInterface
{
    public function name(): string
    {
        return 'gemini';
    }

    public function generate(string $systemPrompt, string $userPrompt, array $options = []): array
    {
        $apiKey = (string) ($options['api_key'] ?? config('kerjajambi.ai.api_key'));
        if ($apiKey === '') {
            throw new RuntimeException('Gemini API key is not configured.');
        }

        $model = (string) ($options['model'] ?? config('kerjajambi.ai.model') ?: 'gemini-2.0-flash');
        $timeout = (int) ($options['timeout'] ?? config('kerjajambi.ai.timeout', 60));

        $response = Http::timeout($timeout)
            ->acceptJson()
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'systemInstruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [['text' => $userPrompt]],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        $response->throw();

        $payload = $response->json();
        $content = (string) data_get($payload, 'candidates.0.content.parts.0.text', '');
        $inputTokens = (int) data_get($payload, 'usageMetadata.promptTokenCount', 0);
        $outputTokens = (int) data_get($payload, 'usageMetadata.candidatesTokenCount', 0);

        return [
            'content' => $content,
            'model' => $model,
            'input_tokens' => $inputTokens,
            'output_tokens' => $outputTokens,
            'estimated_cost_usd' => round(($inputTokens * 0.0000001) + ($outputTokens * 0.0000004), 6),
        ];
    }

    public function analyzeImage(string $systemPrompt, string $userPrompt, string $base64Image, string $mimeType, array $options = []): array
    {
        $apiKey = (string) ($options['api_key'] ?? config('kerjajambi.ai.api_key'));
        if ($apiKey === '') {
            throw new RuntimeException('Gemini API key is not configured.');
        }

        $model = (string) ($options['model'] ?? config('kerjajambi.ai.model') ?: 'gemini-2.0-flash');
        $timeout = (int) ($options['timeout'] ?? config('kerjajambi.ai.timeout', 60));

        $response = Http::timeout($timeout)
            ->acceptJson()
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'systemInstruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $userPrompt],
                            ['inlineData' => ['mimeType' => $mimeType, 'data' => $base64Image]],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        $response->throw();

        $payload = $response->json();

        return [
            'content' => (string) data_get($payload, 'candidates.0.content.parts.0.text', ''),
            'model' => $model,
            'input_tokens' => (int) data_get($payload, 'usageMetadata.promptTokenCount', 0),
            'output_tokens' => (int) data_get($payload, 'usageMetadata.candidatesTokenCount', 0),
            'estimated_cost_usd' => 0.0,
        ];
    }
}
