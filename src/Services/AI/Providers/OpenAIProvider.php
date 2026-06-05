<?php

namespace Fanzly\SocialManager\Services\AI\Providers;

class OpenAIProvider extends AbstractAIProvider
{
    public function key(): string { return 'openai'; }
    public function models(): array { return ['gpt-4.1', 'gpt-4.1-mini', 'gpt-4o-mini']; }

    public function generate(array $payload): array
    {
        $apiKey = $this->setting('api_key');
        $model = $payload['model'] ?? $this->setting('default_model', 'gpt-4.1-mini');
        $messages = $payload['messages'] ?? [
            ['role' => 'system', 'content' => $payload['system'] ?? 'You are a social media strategist. Return JSON only.'],
            ['role' => 'user', 'content' => $payload['prompt'] ?? 'Generate social content ideas.'],
        ];
        $res = $this->client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => ['Authorization' => 'Bearer '.$apiKey, 'Content-Type' => 'application/json'],
            'json' => ['model' => $model, 'messages' => $messages, 'temperature' => $payload['temperature'] ?? 0.7, 'response_format' => ['type' => 'json_object']],
        ]);
        $body = json_decode((string) $res->getBody(), true);
        return $this->safeJson($body['choices'][0]['message']['content'] ?? null) + ['raw' => $body];
    }
}
