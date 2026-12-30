<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Server-side AI assist for content polishing, quality checks, SEO metadata,
 * summaries and category suggestions.
 *
 * The API key is read from the server .env only and never reaches the browser.
 * Every method is fail-soft: a disabled key, a timeout or a gateway error
 * returns null and must never break a page request. Results are suggestions
 * for a human editor and are never auto-published.
 *
 * Two wire formats are supported, selected with AI_DRIVER:
 *  - native (default): DashScope-compatible text-generation gateway
 *      POST {base}/services/aigc/text-generation/generation
 *      {"model":..., "input":{"messages":[...]}, "parameters":{"max_tokens":...,"temperature":...}}
 *      -> output.text
 *  - openai: standard /chat/completions
 *      -> choices.0.message.content
 */
class AIService
{
    public function enabled(): bool
    {
        return filter_var(config('services.ai.enabled', false), FILTER_VALIDATE_BOOLEAN)
            && (string) config('services.ai.key') !== ''
            && (string) config('services.ai.key') !== 'CHANGE_ME_API_KEY'
            && (string) config('services.ai.base_url') !== '';
    }

    public function complete(string $system, string $user, int $maxTokens = 1200): ?string
    {
        if (! $this->enabled()) {
            return null;
        }

        $base = rtrim((string) config('services.ai.base_url'), '/');
        $driver = (string) config('services.ai.driver', 'native');

        try {
            if ($driver === 'openai') {
                $endpoint = str_ends_with($base, '/chat/completions')
                    ? $base
                    : $base.'/chat/completions';
                $payload = [
                    'model' => (string) config('services.ai.model', 'qwen-plus'),
                    'messages' => [
                        ['role' => 'system', 'content' => $system],
                        ['role' => 'user', 'content' => $user],
                    ],
                    'temperature' => 0.4,
                    'max_tokens' => $maxTokens,
                ];
                $path = 'choices.0.message.content';
            } else {
                $endpoint = str_ends_with($base, '/services/aigc/text-generation/generation')
                    ? $base
                    : $base.'/services/aigc/text-generation/generation';
                $payload = [
                    'model' => (string) config('services.ai.model', 'qwen-plus'),
                    'input' => [
                        'messages' => [
                            ['role' => 'system', 'content' => $system],
                            ['role' => 'user', 'content' => $user],
                        ],
                    ],
                    'parameters' => [
                        'max_tokens' => $maxTokens,
                        'temperature' => 0.4,
                    ],
                ];
                $path = 'output.text';
            }

            $response = Http::timeout(30)
                ->connectTimeout(8)
                ->withToken((string) config('services.ai.key'))
                ->acceptJson()
                ->post($endpoint, $payload);

            if (! $response->successful()) {
                // Never log the request body or credentials.
                Log::warning('AI assist request failed', ['status' => $response->status()]);
                return null;
            }

            $text = data_get($response->json(), $path);
            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (\Throwable $e) {
            Log::warning('AI assist unavailable: '.$e->getMessage());
            return null;
        }
    }

    public function polish(string $text): ?string
    {
        return $this->complete(
            'You are an editor of practical English business content. Improve grammar, clarity and naturalness. Keep facts, headings and numbers unchanged. Never invent data. Return only the revised text.',
            mb_substr($text, 0, 9000)
        );
    }

    public function qualityCheck(string $text): ?string
    {
        return $this->complete(
            'You are a content quality reviewer. Check grammar, spelling, punctuation, sentence clarity, tone consistency, duplicated phrasing and unsupported claims. Return a concise bullet list of concrete issues and fixes. Do not invent facts.',
            mb_substr($text, 0, 9000),
            700
        );
    }

    public function seoMetadata(string $title, string $text): ?string
    {
        return $this->complete(
            'You are an SEO editor. Suggest one SEO title (max 60 chars), one meta description (max 155 chars) and 5 keyword phrases, based strictly on the given text. No keyword stuffing. Return plain text lines: TITLE:, DESCRIPTION:, KEYWORDS:.',
            "Title: {$title}\n\n".mb_substr($text, 0, 5000),
            350
        );
    }

    public function summary(string $text): ?string
    {
        return $this->complete(
            'Write a factual 2-3 sentence summary of the given English business article. No marketing language, no invented facts.',
            mb_substr($text, 0, 6000),
            250
        );
    }

    public function categorySuggestion(string $text, array $categories): ?string
    {
        return $this->complete(
            'Suggest the single most suitable category from this list: '.implode(', ', $categories).'. Return only the category name.',
            mb_substr($text, 0, 3000),
            60
        );
    }
}
