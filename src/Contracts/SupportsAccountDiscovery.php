<?php

namespace Fanzly\SocialManager\Contracts;

use Fanzly\SocialManager\Models\SocialAccount;

interface SupportsAccountDiscovery
{
    /**
     * Return child accounts/pages/channels that can be imported after OAuth.
     */
    public function discoverAccounts(SocialAccount $account): array;
}
