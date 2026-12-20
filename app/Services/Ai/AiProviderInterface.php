<?php

namespace App\Services\Ai;

interface AiProviderInterface
{
    public function name(): string;

    /**
     * Generate a text/JSON completion from system and user prompts.
     *
     * @param  array<string, mixed>  $options
     * @return array{
     *     content: string,
     *     model: string,
     *     input_tokens: int,
     *     output_tokens: int,
     *     estimated_cost_usd: float
     * }
     */
    public function generate(string $systemPrompt, string $userPrompt, array $options = []): array;

    /**
     * Analyze a base64-encoded image alongside text instructions.
     *
     * @param  array<string, mixed>  $options
     * @return array{
     *     content: string,
     *     model: string,
     *     input_tokens: int,
     *     output_tokens: int,
     *     estimated_cost_usd: float
     * }
     */
    public function analyzeImage(string $systemPrompt, string $userPrompt, string $base64Image, string $mimeType, array $options = []): array;
}
