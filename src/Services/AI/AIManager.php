<?php

namespace Fanzly\SocialManager\Services\AI;

use Fanzly\SocialManager\Contracts\AIProviderInterface;
use Fanzly\SocialManager\Models\SocialAiProvider;
use InvalidArgumentException;

class AIManager
{
    protected array $instances = [];

    public function provider(?string $key = null): AIProviderInterface
    {
        $key = $key ?: config('social-manager.default_ai_provider', 'openai');
        if (isset($this->instances[$key])) return $this->instances[$key];

        $row = SocialAiProvider::query()->where('key', $key)->where('is_enabled', true)->first();
        $class = $row?->driver_class ?: config("social-manager.ai_providers.$key.driver");
        if (! $class || ! class_exists($class)) {
            throw new InvalidArgumentException("AI provider [$key] is not configured.");
        }
        return $this->instances[$key] = app($class);
    }

    public function generate(array $payload, ?string $provider = null): array
    {
        return $this->provider($provider)->generate($payload);
    }
}
