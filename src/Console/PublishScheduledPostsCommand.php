<?php

namespace Fanzly\SocialManager\Console;

use Fanzly\SocialManager\Jobs\PublishScheduledPostJob;
use Fanzly\SocialManager\Models\SocialPost;
use Illuminate\Console\Command;

class PublishScheduledPostsCommand extends Command
{
    protected $signature = 'social-manager:publish-scheduled {--limit=50}';
    protected $description = 'Dispatch due scheduled social posts to the publishing queue.';

    public function handle(): int
    {
        $posts = SocialPost::query()
            ->where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->limit((int) $this->option('limit'))
            ->get();

        foreach ($posts as $post) {
            $post->update(['status' => 'publishing']);
            PublishScheduledPostJob::dispatch($post->id)->onQueue(config('social-manager.queue'));
        }

        $this->info("Dispatched {$posts->count()} scheduled posts.");
        return self::SUCCESS;
    }
}
