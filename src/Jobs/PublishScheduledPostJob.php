<?php

namespace Fanzly\SocialManager\Jobs;

use Fanzly\SocialManager\Models\SocialPost;
use Fanzly\SocialManager\Services\Publishing\SocialPublisher;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PublishScheduledPostJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $postId) {}

    public function handle(SocialPublisher $publisher): void
    {
        $post = SocialPost::query()->whereKey($this->postId)->firstOrFail();
        $publisher->publishModel($post);
    }
}
