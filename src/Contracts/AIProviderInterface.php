<?php

namespace Fanzly\SocialManager\Contracts;

interface AIProviderInterface
{
    public function key(): string;
    public function models(): array;
    public function generate(array $payload): array;
}
