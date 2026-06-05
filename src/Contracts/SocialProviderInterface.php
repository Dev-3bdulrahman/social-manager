<?php

namespace Fanzly\SocialManager\Contracts;

interface SocialProviderInterface
{
    public function key(): string;
    public function name(): string;
    public function features(): array;
    public function configFields(): array;
}
