<?php

namespace Fanzly\SocialManager\DTOs;

class PublishResultData
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $providerPostId = null,
        public readonly ?string $message = null,
        public readonly array $raw = [],
    ) {}
}
