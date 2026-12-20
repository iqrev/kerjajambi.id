<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ClaudeProvider implements AiProviderInterface
{
    public function name(): string
    {
        return 'claude';
    }

    public function generate(string $systemPrompt, string $userPrompt, array $options = []): array
    {
        $apiKey = (string) ($options['api_key'] ?? config('kerjajambi.ai.api_key'));
        if ($apiKey === '') {
            throw new RuntimeException('Claude API key is not configured.');
        }

        $model = (string) ($options['model'] ?? config('kerjajambi.ai.model') ?: 'claude-3-5-haiku-latest');
        $timeout = (int) ($options['timeout'] ?? config('kerjajambi.ai.timeout', 60));

        $response = Http::timeout($timeout)
            ->withHeaders([
                'x-api-key' => $apiKey,
                'anthropic-version' => '2023-06-01',
            ])
            ->acceptJson()
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => $model,
                'max_tokens' => 2048,
                'temperature' => 0.2,
                'system' => $systemPrompt,
                'messages' => [
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

        $response->throw();

        $payload = $response->json();
        $inputTokens = (int) data_get($payload, 'usage.input_tokens', 0);
        $outputTokens = (int) data_get($payload, 'usage.output_tokens', 0);

        return [
            'content' => (string) data_get($payload, 'content.0.text', ''),
            'model' => (string) data_get($payload, 'model', $model),
            'input_tokens' => $inputTokens,
            'output_tokens' => $outputTokens,
            'estimated_cost_usd' => round(($inputTokens * 0.0000008) + ($outputTokens * 0.000004), 6),
        ];
    }

    public function analyzeImage(string $systemPrompt, string $userPrompt, string $base64Image, string $mimeType, array $options = []): array
    {
        $apiKey = (string) ($options['api_key'] ?? config('kerjajambi.ai.api_key'));
        if ($apiKey === '') {
            throw new RuntimeException('Claude API key is not configured.');
        }

        $model = (string) ($options['model'] ?? config('kerjajambi.ai.model') ?: 'claude-3-5-haiku-latest');
        $timeout = (int) ($options['timeout'] ?? config('kerjajambi.ai.timeout', 60));

        $response = Http::timeout($timeout)
            ->withHeaders([
                'x-api-key' => $apiKey,
                'anthropic-version' => '2023-06-01',
            ])
            ->acceptJson()
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => $model,
                'max_tokens' => 2048,
                'temperature' => 0.1,
                'system' => $systemPrompt,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => $userPrompt],
                            [
                                'type' => 'image',
                                'source' => [
                                    'type' => 'base64',
                                    'media_type' => $mimeType,
                                    'data' => $base64Image,
                                ],
                            ],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        $payload = $response->json();

        return [
            'content' => (string) data_get($payload, 'content.0.text', ''),
            'model' => (string) data_get($payload, 'model', $model),
            'input_tokens' => (int) data_get($payload, 'usage.input_tokens', 0),
            'output_tokens' => (int) data_get($payload, 'usage.output_tokens', 0),
            'estimated_cost_usd' => 0.0,
        ];
    }
}
