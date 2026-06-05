<?php

namespace Fanzly\SocialManager\DTOs;

class SocialPostData
{
    public function __construct(
        public readonly string $providerKey,
        public readonly ?int $accountId,
        public readonly string $type,
        public readonly ?string $title,
        public readonly ?string $caption,
        public readonly array $media = [],
        public readonly array $hashtags = [],
        public readonly array $metadata = [],
    ) {}
}
