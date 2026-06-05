<?php

namespace Fanzly\SocialManager\DTOs;

class ConnectedAccountData
{
    public function __construct(
        public readonly string $providerKey,
        public readonly string $providerAccountId,
        public readonly ?string $name,
        public readonly ?string $username,
        public readonly ?string $avatar,
        public readonly ?string $accessToken,
        public readonly ?string $refreshToken = null,
        public readonly ?string $expiresAt = null,
        public readonly array $scopes = [],
        public readonly array $metadata = [],
    ) {}
}
