<?php

namespace Fanzly\SocialManager\Console;

use Fanzly\SocialManager\Jobs\RefreshSocialAccountTokenJob;
use Fanzly\SocialManager\Models\SocialAccount;
use Illuminate\Console\Command;

class RefreshTokensCommand extends Command
{
    protected $signature = 'social-manager:refresh-tokens {--sync : Run without queue}';
    protected $description = 'Refresh expiring social account tokens where supported.';

    public function handle(): int
    {
        $accounts = SocialAccount::query()->where('status', 'connected')->whereNotNull('refresh_token')->whereNotNull('expires_at')->where('expires_at', '<=', now()->addHour())->get();
        foreach ($accounts as $account) {
            $job = new RefreshSocialAccountTokenJob($account->id);
            $this->option('sync') ? dispatch_sync($job) : dispatch($job)->onQueue(config('social-manager.queue'));
        }
        $this->info('Refresh queued for ' . $accounts->count() . ' accounts.');
        return self::SUCCESS;
    }
}
