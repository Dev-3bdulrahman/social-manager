<?php

namespace Fanzly\SocialManager\Providers\Meta;

use Fanzly\SocialManager\Contracts\SupportsAnalytics;
use Fanzly\SocialManager\Contracts\SupportsOAuth;
use Fanzly\SocialManager\Contracts\SupportsPublishing;
use Fanzly\SocialManager\DTOs\ConnectedAccountData;
use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Providers\AbstractProvider;

class FacebookProvider extends AbstractProvider implements SupportsOAuth, SupportsPublishing, SupportsAnalytics
{
    public function key(): string { return 'facebook'; }
    public function name(): string { return 'Facebook'; }
    public function features(): array { return ['oauth','publish_text','publish_link','publish_image','publish_video','analytics','comments']; }

    public function getAuthUrl(array $state = []): string
    {
        $version = $this->setting('api_version', 'v23.0');
        return 'https://www.facebook.com/' . $version . '/dialog/oauth?' . http_build_query([
            'client_id' => $this->setting('client_id'),
            'redirect_uri' => $this->redirectUri(),
            'state' => base64_encode(json_encode($state)),
            'scope' => implode(',', $this->scopes(['pages_show_list','pages_read_engagement','pages_manage_posts','pages_manage_metadata'])),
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
        $me = $this->http->get("https://graph.facebook.com/{$version}/me", ['fields' => 'id,name', 'access_token' => $accessToken]);
        $pages = $this->http->get("https://graph.facebook.com/{$version}/me/accounts", ['fields' => 'id,name,access_token,picture', 'access_token' => $accessToken]);

        return new ConnectedAccountData(
            providerKey: $this->key(),
            providerAccountId: (string) $me['id'],
            name: $me['name'] ?? null,
            username: null,
            avatar: null,
            accessToken: $accessToken,
            refreshToken: null,
            expiresAt: isset($token['expires_in']) ? now()->addSeconds((int) $token['expires_in'])->toDateTimeString() : null,
            scopes: $this->scopes(),
            metadata: ['facebook_user' => $me, 'pages' => $pages['data'] ?? []]
        );
    }

    public function publish(SocialPostData $post): PublishResultData
    {
        $account = $this->account($post);
        $version = $this->setting('api_version', 'v23.0');
        $message = $this->captionWithHashtags($post);
        $url = $this->firstMediaUrl($post);

        if (in_array($post->type, ['image','photo'], true) && $url) {
            $response = $this->http->postForm("https://graph.facebook.com/{$version}/{$account->provider_account_id}/photos", [
                'url' => $url,
                'caption' => $message,
                'published' => true,
                'access_token' => $account->access_token,
            ]);
            return new PublishResultData(true, $response['post_id'] ?? $response['id'] ?? null, 'Facebook photo published.', $response);
        }

        if ($post->type === 'video' && $url) {
            $response = $this->http->postForm("https://graph-video.facebook.com/{$version}/{$account->provider_account_id}/videos", [
                'file_url' => $url,
                'description' => $message,
                'access_token' => $account->access_token,
            ]);
            return new PublishResultData(true, $response['id'] ?? null, 'Facebook video upload started.', $response);
        }

        $response = $this->http->postForm("https://graph.facebook.com/{$version}/{$account->provider_account_id}/feed", array_filter([
            'message' => $message,
            'link' => $post->metadata['link'] ?? null,
            'access_token' => $account->access_token,
        ]));

        return new PublishResultData(true, $response['id'] ?? null, 'Facebook post published.', $response);
    }


    public function metrics(string $providerPostId, ?\Fanzly\SocialManager\Models\SocialPost $post = null): array
    {
        $account = $post?->account;
        if (!$account) return [];
        $version = $this->setting('api_version', 'v23.0');
        $data = $this->http->get("https://graph.facebook.com/{$version}/{$providerPostId}", [
            'fields' => 'shares,comments.summary(true),reactions.summary(true)',
            'access_token' => $account->access_token,
        ]);
        return [
            'views' => 0,
            'likes' => (int) ($data['reactions']['summary']['total_count'] ?? 0),
            'comments' => (int) ($data['comments']['summary']['total_count'] ?? 0),
            'shares' => (int) ($data['shares']['count'] ?? 0),
            'saves' => 0,
            'raw' => $data,
        ];
    }

}
