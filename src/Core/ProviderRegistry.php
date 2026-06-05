<?php

namespace Fanzly\SocialManager\Core;

use Fanzly\SocialManager\Contracts\SocialProviderInterface;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;

class ProviderRegistry
{
    public function __construct(private readonly Container $app) {}

    /** @return array<string, SocialProviderInterface> */
    public function all(): array
    {
        $providers = [];
        foreach (config('social-manager.providers', []) as $configuredKey => $class) {
            if (!class_exists($class)) {
                continue;
            }
            $provider = $this->app->make($class);
            if ($provider instanceof SocialProviderInterface) {
                $providers[$provider->key()] = $provider;
            }
        }
        return $providers;
    }

    public function make(string $key): SocialProviderInterface
    {
        $provider = $this->all()[$key] ?? null;
        if (!$provider) {
            throw new InvalidArgumentException("Social provider [$key] is not registered.");
        }
        return $provider;
    }
}
