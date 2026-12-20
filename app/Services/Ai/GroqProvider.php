<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GroqProvider implements AiProviderInterface
{
    public function name(): string
    {
        return 'groq';
    }

    public function generate(string $systemPrompt, string $userPrompt, array $options = []): array
    {
        $apiKey = (string) ($options['api_key'] ?? config('kerjajambi.ai.api_key'));
        if ($apiKey === '') {
            throw new RuntimeException('Groq API key is not configured.');
        }

        $model = (string) ($options['model'] ?? config('kerjajambi.ai.model') ?: 'llama-3.3-70b-versatile');
        $timeout = (int) ($options['timeout'] ?? config('kerjajambi.ai.timeout', 60));

        $response = Http::timeout($timeout)
            ->withToken($apiKey)
            ->acceptJson()
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => $model,
                'temperature' => 0.2,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

        $response->throw();

        $payload = $response->json();
        $inputTokens = (int) data_get($payload, 'usage.prompt_tokens', 0);
        $outputTokens = (int) data_get($payload, 'usage.completion_tokens', 0);

        return [
            'content' => (string) data_get($payload, 'choices.0.message.content', ''),
            'model' => (string) data_get($payload, 'model', $model),
            'input_tokens' => $inputTokens,
            'output_tokens' => $outputTokens,
            'estimated_cost_usd' => round(($inputTokens * 0.00000059) + ($outputTokens * 0.00000079), 6),
        ];
    }

    public function analyzeImage(string $systemPrompt, string $userPrompt, string $base64Image, string $mimeType, array $options = []): array
    {
        $apiKey = (string) ($options['api_key'] ?? config('kerjajambi.ai.api_key'));
        if ($apiKey === '') {
            throw new RuntimeException('Groq API key is not configured.');
        }

        $model = (string) ($options['model'] ?? config('kerjajambi.ai.model') ?: 'llama-3.2-11b-vision-preview');
        $timeout = (int) ($options['timeout'] ?? config('kerjajambi.ai.timeout', 60));

        $response = Http::timeout($timeout)
            ->withToken($apiKey)
            ->acceptJson()
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => $model,
                'temperature' => 0.1,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => $userPrompt],
                            ['type' => 'image_url', 'image_url' => ['url' => "data:{$mimeType};base64,{$base64Image}"]],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        $payload = $response->json();

        return [
            'content' => (string) data_get($payload, 'choices.0.message.content', ''),
            'model' => (string) data_get($payload, 'model', $model),
            'input_tokens' => (int) data_get($payload, 'usage.prompt_tokens', 0),
            'output_tokens' => (int) data_get($payload, 'usage.completion_tokens', 0),
            'estimated_cost_usd' => 0.0,
        ];
    }
}
