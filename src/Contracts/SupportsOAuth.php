<?php

namespace Fanzly\SocialManager\Contracts;

use Fanzly\SocialManager\DTOs\ConnectedAccountData;

interface SupportsOAuth
{
    public function getAuthUrl(array $state = []): string;
    public function handleCallback(array $payload): ConnectedAccountData;
}
