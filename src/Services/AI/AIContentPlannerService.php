<?php

namespace Fanzly\SocialManager\Services\AI;

use Fanzly\SocialManager\Services\Http\SocialApiClient;
use Fanzly\SocialManager\Services\Settings\ProviderSettingsService;
use RuntimeException;

class AIContentPlannerService
{
    public function __construct(
        private readonly ProviderSettingsService $settings,
        private readonly SocialApiClient $http,
    ) {}

    public function generatePlan(array $payload): array
    {
        $apiKey = $this->settings->get('openai', 'api_key') ?: $this->settings->get('openai', 'OPENAI_API_KEY');
        if (!$apiKey) {
            throw new RuntimeException('OpenAI API key is missing. Add it from Social Manager provider settings using provider_key=openai and key=api_key.');
        }

        $model = config('social-manager.openai.model', 'gpt-4.1-mini');
        $response = $this->http->postJson('https://api.openai.com/v1/responses', [
            'model' => $model,
            'input' => [
                [
                    'role' => 'system',
                    'content' => 'You are a social media strategist. Return only valid JSON matching the requested schema.',
                ],
                [
                    'role' => 'user',
                    'content' => json_encode([
                        'task' => 'Create a weekly multi-platform social media content plan.',
                        'payload' => $payload,
                        'schema' => [
                            'ideas' => [[
                                'title' => 'string',
                                'platform' => 'facebook|instagram|youtube|tiktok|linkedin|x|pinterest|telegram',
                                'post_type' => 'text|image|video|reel|short|pin',
                                'caption' => 'string',
                                'hashtags' => ['string'],
                                'best_time' => 'YYYY-MM-DD HH:MM:SS',
                                'creative_brief' => 'string',
                            ]],
                        ],
                    ], JSON_UNESCAPED_UNICODE),
                ],
            ],
            'text' => [
                'format' => [
                    'type' => 'json_schema',
                    'name' => 'social_content_plan',
                    'schema' => [
                        'type' => 'object',
                        'additionalProperties' => false,
                        'required' => ['ideas'],
                        'properties' => [
                            'ideas' => [
                                'type' => 'array',
                                'items' => [
                                    'type' => 'object',
                                    'additionalProperties' => false,
                                    'required' => ['title','platform','post_type','caption','hashtags','best_time','creative_brief'],
                                    'properties' => [
                                        'title' => ['type' => 'string'],
                                        'platform' => ['type' => 'string'],
                                        'post_type' => ['type' => 'string'],
                                        'caption' => ['type' => 'string'],
                                        'hashtags' => ['type' => 'array', 'items' => ['type' => 'string']],
                                        'best_time' => ['type' => 'string'],
                                        'creative_brief' => ['type' => 'string'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ], ['Authorization' => 'Bearer ' . $apiKey, 'Content-Type' => 'application/json']);

        $text = $response['output'][0]['content'][0]['text'] ?? $response['output_text'] ?? null;
        $decoded = is_string($text) ? json_decode($text, true) : null;

        if (!is_array($decoded)) {
            throw new RuntimeException('AI response was not valid JSON.');
        }

        return $decoded;
    }
}
