<?php

namespace App\Services\Ai;

use App\Models\AiUsageLog;
use App\Models\Setting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use InvalidArgumentException;
use JsonException;
use RuntimeException;
use Throwable;

class AiManager
{
    public function driver(?string $name = null): AiProviderInterface
    {
        $resolved = strtolower((string) ($name ?: config('kerjajambi.ai.provider', 'mock')));

        return match ($resolved) {
            'gemini' => new GeminiProvider,
            'groq' => new GroqProvider,
            'claude' => new ClaudeProvider,
            'mock' => new MockAiProvider,
            default => throw new InvalidArgumentException("Unsupported AI provider: {$resolved}"),
        };
    }

    /**
     * Execute an AI JSON request with retry, optional fallback provider, strict JSON decoding, and safe metadata logging.
     *
     * @param  array<string, mixed>  $options
     * @return array{data: array<string, mixed>, provider: string, model: string}
     */
    public function generateJson(
        string $feature,
        string $promptVersion,
        string $systemPrompt,
        string $userPrompt,
        array $options = [],
    ): array {
        if (! Setting::isAiEnabled()) {
            throw new RuntimeException('Fitur AI sedang dinonaktifkan oleh admin.');
        }

        $primary = strtolower((string) ($options['provider'] ?? config('kerjajambi.ai.provider', 'mock')));
        $fallback = config('kerjajambi.ai.fallback_provider');
        $providers = [$primary];

        if (is_string($fallback) && $fallback !== '' && strtolower($fallback) !== $primary) {
            $providers[] = strtolower($fallback);
        }

        $maxRetries = max(0, (int) config('kerjajambi.ai.max_retries', 2));
        $lastError = null;

        foreach ($providers as $providerName) {
            $driver = $this->driver($providerName);

            for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {
                $startedAt = hrtime(true);

                try {
                    $result = $driver->generate($systemPrompt, $userPrompt, $options);
                    $decoded = $this->decodeJsonContent($result['content']);
                    $durationMs = (int) round((hrtime(true) - $startedAt) / 1_000_000);

                    $this->logUsage(
                        feature: $feature,
                        provider: $driver->name(),
                        model: $result['model'],
                        promptVersion: $promptVersion,
                        status: 'success',
                        inputTokens: $result['input_tokens'],
                        outputTokens: $result['output_tokens'],
                        estimatedCostUsd: $result['estimated_cost_usd'],
                        durationMs: $durationMs,
                        errorCode: null,
                    );

                    return [
                        'data' => $decoded,
                        'provider' => $driver->name(),
                        'model' => $result['model'],
                    ];
                } catch (Throwable $exception) {
                    $lastError = $exception;
                    $durationMs = (int) round((hrtime(true) - $startedAt) / 1_000_000);

                    $this->logUsage(
                        feature: $feature,
                        provider: $driver->name(),
                        model: (string) ($options['model'] ?? config('kerjajambi.ai.model') ?: $driver->name()),
                        promptVersion: $promptVersion,
                        status: 'failed',
                        inputTokens: 0,
                        outputTokens: 0,
                        estimatedCostUsd: 0.0,
                        durationMs: $durationMs,
                        errorCode: $this->resolveErrorCode($exception),
                    );

                    if (! $this->shouldRetry($exception) || $attempt >= $maxRetries) {
                        break;
                    }
                }
            }
        }

        throw $lastError ?? new RuntimeException('AI generation failed without specific error.');
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeJsonContent(string $rawContent): array
    {
        $trimmed = trim($rawContent);
        if (str_starts_with($trimmed, '```')) {
            $trimmed = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $trimmed) ?? $trimmed;
        }

        try {
            $decoded = json_decode($trimmed, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('AI returned malformed JSON response.', 0, $exception);
        }

        if (! is_array($decoded) || array_is_list($decoded)) {
            throw new RuntimeException('AI JSON payload must be an associative object.');
        }

        return $decoded;
    }

    private function shouldRetry(Throwable $exception): bool
    {
        if ($exception instanceof ConnectionException) {
            return true;
        }

        if ($exception instanceof RequestException) {
            $status = $exception->response?->status();

            return $status === 429 || ($status !== null && $status >= 500);
        }

        return false;
    }

    private function resolveErrorCode(Throwable $exception): string
    {
        if ($exception instanceof RequestException && $exception->response !== null) {
            return 'http_'.$exception->response->status();
        }

        if ($exception instanceof ConnectionException) {
            return 'connection_error';
        }

        return class_basename($exception);
    }

    private function logUsage(
        string $feature,
        string $provider,
        string $model,
        string $promptVersion,
        string $status,
        int $inputTokens,
        int $outputTokens,
        float $estimatedCostUsd,
        int $durationMs,
        ?string $errorCode,
    ): void {
        // Persist metadata only; prompts, CV body, and customer PII are never logged here.
        AiUsageLog::query()->create([
            'feature' => $feature,
            'provider' => $provider,
            'model' => $model,
            'prompt_version' => $promptVersion,
            'status' => $status,
            'input_tokens' => $inputTokens,
            'output_tokens' => $outputTokens,
            'estimated_cost_usd' => $estimatedCostUsd,
            'duration_ms' => $durationMs,
            'error_code' => $errorCode,
            'created_at' => now(),
        ]);
    }
}
