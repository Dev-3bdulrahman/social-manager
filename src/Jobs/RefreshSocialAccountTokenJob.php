<?php

namespace Fanzly\SocialManager\Jobs;

use Fanzly\SocialManager\Models\SocialAccount;
use Fanzly\SocialManager\Services\Tokens\SocialTokenManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RefreshSocialAccountTokenJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public function __construct(public int $accountId) {}
    public function handle(SocialTokenManager $manager): void
    {
        $account = SocialAccount::query()->whereKey($this->accountId)->firstOrFail();
        $manager->refreshIfNeeded($account, 3600);
    }
}
