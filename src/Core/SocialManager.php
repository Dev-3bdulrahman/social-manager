<?php

namespace Fanzly\SocialManager\Core;

use Fanzly\SocialManager\Contracts\SocialProviderInterface;

class SocialManager
{
    public function __construct(private readonly ProviderRegistry $registry) {}

    public function provider(string $key): SocialProviderInterface
    {
        return $this->registry->make($key);
    }

    public function providers(): array
    {
        return $this->registry->all();
    }
}
