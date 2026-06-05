<?php

namespace Fanzly\SocialManager\Providers\LinkedIn;

use Fanzly\SocialManager\Contracts\SupportsAnalytics;
use Fanzly\SocialManager\Contracts\SupportsOAuth;
use Fanzly\SocialManager\Contracts\SupportsPublishing;
use Fanzly\SocialManager\Contracts\SupportsTokenRefresh;
use Fanzly\SocialManager\DTOs\ConnectedAccountData;
use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Providers\AbstractProvider;

class LinkedInProvider extends AbstractProvider implements SupportsOAuth, SupportsPublishing, SupportsAnalytics, SupportsTokenRefresh
{
    public function key(): string { return 'linkedin'; }
    public function name(): string { return 'LinkedIn'; }
    public function features(): array { return ['oauth','publish_text','publish_image','publish_company_page','analytics']; }

    public function getAuthUrl(array $state = []): string
    {
        return 'https://www.linkedin.com/oauth/v2/authorization?' . http_build_query([
            'response_type' => 'code',
            'client_id' => $this->setting('client_id'),
            'redirect_uri' => $this->redirectUri(),
            'state' => base64_encode(json_encode($state)),
            'scope' => implode(' ', $this->scopes(['openid','profile','w_member_social'])),
        ]);
    }

    public function handleCallback(array $payload): ConnectedAccountData
    {
        $token = $this->http->postForm('https://www.linkedin.com/oauth/v2/accessToken', [
            'grant_type' => 'authorization_code',
            'code' => $payload['code'] ?? null,
            'redirect_uri' => $this->redirectUri(),
            'client_id' => $this->setting('client_id'),
            'client_secret' => $this->setting('client_secret'),
        ]);
        $accessToken = $token['access_token'] ?? null;
        $me = $this->http->get('https://api.linkedin.com/v2/userinfo', [], ['Authorization' => 'Bearer ' . $accessToken]);

        return new ConnectedAccountData(
            providerKey: $this->key(),
            providerAccountId: 'urn:li:person:' . ($me['sub'] ?? 'unknown'),
            name: $me['name'] ?? null,
            username: $me['email'] ?? null,
            avatar: $me['picture'] ?? null,
            accessToken: $accessToken,
            refreshToken: $token['refresh_token'] ?? null,
            expiresAt: isset($token['expires_in']) ? now()->addSeconds((int) $token['expires_in'])->toDateTimeString() : null,
            scopes: $this->scopes(),
            metadata: ['profile' => $me]
        );
    }

    public function publish(SocialPostData $post): PublishResultData
    {
        $account = $this->account($post);
        $author = $post->metadata['author_urn'] ?? $account->provider_account_id;
        $payload = [
            'author' => $author,
            'commentary' => $this->captionWithHashtags($post),
            'visibility' => $post->metadata['visibility'] ?? 'PUBLIC',
            'distribution' => ['feedDistribution' => 'MAIN_FEED'],
            'lifecycleState' => 'PUBLISHED',
        ];

        $response = $this->http->postJson('https://api.linkedin.com/rest/posts', $payload, [
            'Authorization' => 'Bearer ' . $account->access_token,
            'LinkedIn-Version' => $this->setting('api_version', '202605'),
            'X-Restli-Protocol-Version' => '2.0.0',
            'Content-Type' => 'application/json',
        ]);

        return new PublishResultData(true, $response['id'] ?? $response['x-restli-id'] ?? null, 'LinkedIn post published.', $response);
    }


    public function metrics(string $providerPostId, ?\Fanzly\SocialManager\Models\SocialPost $post = null): array
    {
        return ['views' => 0, 'likes' => 0, 'comments' => 0, 'shares' => 0, 'saves' => 0, 'raw' => ['note' => 'LinkedIn organic analytics require approved Marketing API access and organization/member permissions.']];
    }



    public function refreshToken(\Fanzly\SocialManager\Models\SocialAccount $account): \Fanzly\SocialManager\Models\SocialAccount
    {
        $token = $this->http->postForm('https://www.linkedin.com/oauth/v2/accessToken', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $account->refresh_token,
            'client_id' => $this->setting('client_id'),
            'client_secret' => $this->setting('client_secret'),
        ]);
        $account->update([
            'access_token' => $token['access_token'] ?? $account->access_token,
            'refresh_token' => $token['refresh_token'] ?? $account->refresh_token,
            'expires_at' => isset($token['expires_in']) ? now()->addSeconds((int) $token['expires_in']) : $account->expires_at,
            'status' => 'connected',
        ]);
        return $account->fresh();
    }

}
