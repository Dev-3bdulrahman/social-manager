<?php

namespace Fanzly\SocialManager\Console;

use Fanzly\SocialManager\Jobs\CollectPostMetricsJob;
use Fanzly\SocialManager\Models\SocialPost;
use Illuminate\Console\Command;

class CollectMetricsCommand extends Command
{
    protected $signature = 'social-manager:collect-metrics {--sync : Run without queue}';
    protected $description = 'Collect metrics for published social posts.';

    public function handle(): int
    {
        $query = SocialPost::query()->where('status', 'published')->whereNotNull('provider_post_id');
        $count = 0;
        $query->chunkById(100, function ($posts) use (&$count) {
            foreach ($posts as $post) {
                $count++;
                $job = new CollectPostMetricsJob($post->id);
                $this->option('sync') ? dispatch_sync($job) : dispatch($job)->onQueue(config('social-manager.queue'));
            }
        });
        $this->info("Metrics collection queued for {$count} posts.");
        return self::SUCCESS;
    }
}
