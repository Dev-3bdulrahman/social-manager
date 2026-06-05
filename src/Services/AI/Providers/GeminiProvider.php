<?php

namespace Fanzly\SocialManager\Services\AI\Providers;

class GeminiProvider extends AbstractAIProvider
{
    public function key(): string { return 'gemini'; }
    public function models(): array { return ['gemini-1.5-pro', 'gemini-1.5-flash']; }
    public function generate(array $payload): array
    {
        $apiKey = $this->setting('api_key');
        $model = $payload['model'] ?? $this->setting('default_model', 'gemini-1.5-flash');
        $res = $this->client->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
            'json' => ['contents' => [['parts' => [['text' => ($payload['system'] ?? 'Return JSON only.')."\n".($payload['prompt'] ?? 'Generate social content ideas as JSON.')]]]]],
        ]);
        $body = json_decode((string) $res->getBody(), true);
        return $this->safeJson($body['candidates'][0]['content']['parts'][0]['text'] ?? null) + ['raw'=>$body];
    }
}
