<?php

namespace Fanzly\SocialManager\Services\AI\Providers;

use Fanzly\SocialManager\Contracts\AIProviderInterface;
use Fanzly\SocialManager\Services\AI\AIProviderSettingsService;
use GuzzleHttp\Client;

abstract class AbstractAIProvider implements AIProviderInterface
{
    public function __construct(protected AIProviderSettingsService $settings, protected Client $client = new Client(['timeout' => 60])) {}

    protected function setting(string $key, mixed $default = null): mixed
    {
        return $this->settings->get($this->key(), $key, $default);
    }

    protected function safeJson(?string $text): array
    {
        if (! $text) return [];
        $json = json_decode($text, true);
        return is_array($json) ? $json : ['text' => $text];
    }
}
