<?php

namespace Fanzly\SocialManager\Services\Publishing;

use Fanzly\SocialManager\Contracts\SupportsPublishing;
use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Models\SocialPost;
use Fanzly\SocialManager\Services\Logging\SocialActivityLogger;
use Fanzly\SocialManager\Services\Notifications\SocialNotificationService;
use Fanzly\SocialManager\Services\RateLimit\SocialRateLimiter;
use Fanzly\SocialManager\Services\Tokens\SocialTokenManager;
use RuntimeException;

class SocialPublisher
{
    public function __construct(
        private readonly ProviderRegistry $registry,
        private readonly SocialActivityLogger $logger,
        private readonly SocialTokenManager $tokenManager,
        private readonly SocialRateLimiter $rateLimiter,
        private readonly SocialNotificationService $notifications,
    ) {}

    public function publishModel(SocialPost $post): void
    {
        if (in_array($post->status, ['draft', 'pending_approval', 'rejected'], true)) {
            throw new RuntimeException('Post is not approved for publishing.');
        }

        $this->rateLimiter->hit($post->provider_key, 'publish', (int) config('social-manager.publish_rate_limit', 60), 60);
        $post->update(['status' => 'publishing', 'error_message' => null, 'last_attempt_at' => now()]);
        $provider = $this->registry->make($post->provider_key);
        if (!$provider instanceof SupportsPublishing) {
            throw new RuntimeException("Provider [{$post->provider_key}] does not support publishing.");
        }

        if ($post->account) {
            $this->tokenManager->refreshIfNeeded($post->account);
        }

        try {
            $result = $provider->publish(new SocialPostData(
                providerKey: $post->provider_key,
                accountId: $post->social_account_id,
                type: $post->post_type,
                title: $post->title,
                caption: $post->caption,
                media: $post->media ?? [],
                hashtags: $post->hashtags ?? [],
                metadata: $post->metadata ?? []
            ));

            $post->update([
                'status' => $result->success ? 'published' : 'failed',
                'published_at' => $result->success ? now() : null,
                'provider_post_id' => $result->providerPostId,
                'error_message' => $result->success ? null : $result->message,
                'metadata' => array_merge($post->metadata ?? [], ['publish_result' => $result->raw, 'publish_message' => $result->message]),
            ]);
            $this->logger->log('post.publish.' . ($result->success ? 'success' : 'failed'), $result->message, $result->raw, $result->success ? 'info' : 'error', $post, $post->user_id, $post->provider_key);
            $this->notifications->create($post->user_id, $result->success ? 'post_published' : 'post_failed', $result->success ? 'تم نشر المنشور' : 'فشل نشر المنشور', $result->message, ['post_id' => $post->id, 'provider' => $post->provider_key]);
        } catch (\Throwable $e) {
            $post->increment('retry_count');
            $post->update(['status' => 'failed', 'error_message' => $e->getMessage(), 'last_attempt_at' => now()]);
            $this->logger->log('post.publish.exception', $e->getMessage(), ['trace' => config('app.debug') ? $e->getTraceAsString() : null], 'error', $post, $post->user_id, $post->provider_key);
            $this->notifications->create($post->user_id, 'post_failed', 'فشل نشر المنشور', $e->getMessage(), ['post_id' => $post->id, 'provider' => $post->provider_key]);
            throw $e;
        }
    }
}
