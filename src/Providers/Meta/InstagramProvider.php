<?php

namespace Fanzly\SocialManager\Providers\Meta;

use Fanzly\SocialManager\Contracts\SupportsAnalytics;
use Fanzly\SocialManager\Contracts\SupportsOAuth;
use Fanzly\SocialManager\Contracts\SupportsPublishing;
use Fanzly\SocialManager\DTOs\ConnectedAccountData;
use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Providers\AbstractProvider;
use RuntimeException;

class InstagramProvider extends AbstractProvider implements SupportsOAuth, SupportsPublishing, SupportsAnalytics
{
    public function key(): string { return 'instagram'; }
    public function name(): string { return 'Instagram'; }
    public function features(): array { return ['oauth','publish_image','publish_reel','publish_video','publish_carousel','analytics','comments']; }

    public function getAuthUrl(array $state = []): string
    {
        $version = $this->setting('api_version', 'v23.0');
        return 'https://www.facebook.com/' . $version . '/dialog/oauth?' . http_build_query([
            'client_id' => $this->setting('client_id'),
            'redirect_uri' => $this->redirectUri(),
            'state' => base64_encode(json_encode($state)),
            'scope' => implode(',', $this->scopes(['pages_show_list','instagram_business_basic','instagram_business_content_publish','instagram_manage_insights','instagram_manage_comments'])),
            'response_type' => 'code',
        ]);
    }

    public function handleCallback(array $payload): ConnectedAccountData
    {
        $version = $this->setting('api_version', 'v23.0');
        $token = $this->http->get("https://graph.facebook.com/{$version}/oauth/access_token", [
            'client_id' => $this->setting('client_id'),
            'client_secret' => $this->setting('client_secret'),
            'redirect_uri' => $this->redirectUri(),
            'code' => $payload['code'] ?? null,
        ]);
        $accessToken = $token['access_token'] ?? null;
        $pages = $this->http->get("https://graph.facebook.com/{$version}/me/accounts", [
            'fields' => 'id,name,access_token,instagram_business_account{id,username,name,profile_picture_url}',
            'access_token' => $accessToken,
        ]);
        $ig = collect($pages['data'] ?? [])->pluck('instagram_business_account')->filter()->first();
        if (!$ig) {
            throw new RuntimeException('No Instagram Business/Creator account linked to the authorized Facebook Pages.');
        }

        return new ConnectedAccountData(
            providerKey: $this->key(),
            providerAccountId: (string) $ig['id'],
            name: $ig['name'] ?? $ig['username'] ?? null,
            username: $ig['username'] ?? null,
            avatar: $ig['profile_picture_url'] ?? null,
            accessToken: $accessToken,
            refreshToken: null,
            expiresAt: isset($token['expires_in']) ? now()->addSeconds((int) $token['expires_in'])->toDateTimeString() : null,
            scopes: $this->scopes(),
            metadata: ['pages' => $pages['data'] ?? []]
        );
    }

    public function publish(SocialPostData $post): PublishResultData
    {
        $account = $this->account($post);
        $version = $this->setting('api_version', 'v23.0');
        $caption = $this->captionWithHashtags($post);
        $mediaUrl = $this->firstMediaUrl($post);
        if (!$mediaUrl) {
            throw new RuntimeException('Instagram publishing requires a public image_url or video_url.');
        }

        $payload = ['caption' => $caption, 'access_token' => $account->access_token];
        if (in_array($post->type, ['reel','video'], true)) {
            $payload['media_type'] = 'REELS';
            $payload['video_url'] = $mediaUrl;
        } else {
            $payload['image_url'] = $mediaUrl;
        }

        $container = $this->http->postForm("https://graph.facebook.com/{$version}/{$account->provider_account_id}/media", $payload);
        $creationId = $container['id'] ?? null;
        if (!$creationId) {
            throw new RuntimeException('Instagram container was not created.');
        }

        $publish = $this->http->postForm("https://graph.facebook.com/{$version}/{$account->provider_account_id}/media_publish", [
            'creation_id' => $creationId,
            'access_token' => $account->access_token,
        ]);

        return new PublishResultData(true, $publish['id'] ?? null, 'Instagram media published.', ['container' => $container, 'publish' => $publish]);
    }


    public function metrics(string $providerPostId, ?\Fanzly\SocialManager\Models\SocialPost $post = null): array
    {
        $account = $post?->account;
        if (!$account) return [];
        $version = $this->setting('api_version', 'v23.0');
        $data = $this->http->get("https://graph.facebook.com/{$version}/{$providerPostId}", [
            'fields' => 'like_count,comments_count,insights.metric(reach,saved,shares,plays,total_interactions)',
            'access_token' => $account->access_token,
        ]);
        $insights = collect($data['insights']['data'] ?? [])->mapWithKeys(fn ($m) => [$m['name'] => $m['values'][0]['value'] ?? 0])->all();
        return [
            'views' => (int) ($insights['plays'] ?? $insights['reach'] ?? 0),
            'likes' => (int) ($data['like_count'] ?? 0),
            'comments' => (int) ($data['comments_count'] ?? 0),
            'shares' => (int) ($insights['shares'] ?? 0),
            'saves' => (int) ($insights['saved'] ?? 0),
            'raw' => $data,
        ];
    }

}
