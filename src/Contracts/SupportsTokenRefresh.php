<?php

namespace Fanzly\SocialManager\Contracts;

use Fanzly\SocialManager\Models\SocialAccount;

interface SupportsTokenRefresh
{
    public function refreshToken(SocialAccount $account): SocialAccount;
}
