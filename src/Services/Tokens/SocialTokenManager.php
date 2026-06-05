<?php

namespace Fanzly\SocialManager\Services\Tokens;

use Fanzly\SocialManager\Contracts\SupportsTokenRefresh;
use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\Models\SocialAccount;
use Fanzly\SocialManager\Services\Logging\SocialActivityLogger;

class SocialTokenManager
{
    public function __construct(private readonly ProviderRegistry $registry, private readonly SocialActivityLogger $logger) {}

    public function refreshIfNeeded(SocialAccount $account, int $graceSeconds = 600): SocialAccount
    {
        if (!$account->isExpired($graceSeconds)) {
            return $account;
        }

        $provider = $this->registry->make($account->provider_key);
        if (!$provider instanceof SupportsTokenRefresh) {
            $this->logger->log('token.refresh.skipped', 'Provider does not support token refresh.', [], 'warning', $account, $account->user_id, $account->provider_key);
            return $account;
        }

        try {
            $account = $provider->refreshToken($account);
            $this->logger->log('token.refresh.success', 'Token refreshed successfully.', [], 'info', $account, $account->user_id, $account->provider_key);
        } catch (\Throwable $e) {
            $account->update(['status' => 'reconnect_required']);
            $this->logger->log('token.refresh.failed', $e->getMessage(), [], 'error', $account, $account->user_id, $account->provider_key);
        }

        return $account;
    }
}
