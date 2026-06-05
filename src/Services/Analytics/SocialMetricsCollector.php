<?php

namespace Fanzly\SocialManager\Services\Analytics;

use Fanzly\SocialManager\Contracts\SupportsAnalytics;
use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\Models\SocialPost;
use Fanzly\SocialManager\Services\Logging\SocialActivityLogger;

class SocialMetricsCollector
{
    public function __construct(private readonly ProviderRegistry $registry, private readonly SocialActivityLogger $logger) {}

    public function collectForPost(SocialPost $post): void
    {
        if (!$post->provider_post_id) {
            return;
        }
        $provider = $this->registry->make($post->provider_key);
        if (!$provider instanceof SupportsAnalytics) {
            return;
        }
        try {
            $metrics = $provider->metrics($post->provider_post_id, $post);
            $post->metrics()->create([
                'views' => (int) ($metrics['views'] ?? 0),
                'likes' => (int) ($metrics['likes'] ?? 0),
                'comments' => (int) ($metrics['comments'] ?? 0),
                'shares' => (int) ($metrics['shares'] ?? 0),
                'saves' => (int) ($metrics['saves'] ?? 0),
                'watch_time' => (int) ($metrics['watch_time'] ?? 0),
                'ctr' => $metrics['ctr'] ?? null,
                'raw' => $metrics['raw'] ?? $metrics,
                'collected_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $this->logger->log('metrics.collect.failed', $e->getMessage(), [], 'error', $post, $post->user_id, $post->provider_key);
        }
    }
}
