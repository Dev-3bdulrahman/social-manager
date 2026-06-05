<?php

namespace Fanzly\SocialManager\Services\AI\Providers;

class ClaudeProvider extends AbstractAIProvider
{
    public function key(): string { return 'claude'; }
    public function models(): array { return ['claude-3-5-sonnet-latest', 'claude-3-5-haiku-latest']; }
    public function generate(array $payload): array
    {
        $apiKey = $this->setting('api_key');
        $model = $payload['model'] ?? $this->setting('default_model', 'claude-3-5-haiku-latest');
        $res = $this->client->post('https://api.anthropic.com/v1/messages', [
            'headers' => ['x-api-key' => $apiKey, 'anthropic-version' => '2023-06-01', 'Content-Type' => 'application/json'],
            'json' => ['model'=>$model,'max_tokens'=>$payload['max_tokens'] ?? 2048,'system'=>$payload['system'] ?? 'Return JSON only.','messages'=>[['role'=>'user','content'=>$payload['prompt'] ?? 'Generate social content ideas as JSON.']]],
        ]);
        $body = json_decode((string) $res->getBody(), true);
        return $this->safeJson($body['content'][0]['text'] ?? null) + ['raw'=>$body];
    }
}
