<?php

namespace Fanzly\SocialManager\Providers\X;

use Fanzly\SocialManager\Contracts\SupportsOAuth;
use Fanzly\SocialManager\Contracts\SupportsPublishing;
use Fanzly\SocialManager\Contracts\SupportsTokenRefresh;
use Fanzly\SocialManager\DTOs\ConnectedAccountData;
use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Providers\AbstractProvider;

class XProvider extends AbstractProvider implements SupportsOAuth, SupportsPublishing, SupportsTokenRefresh
{
    public function key(): string { return 'x'; }
    public function name(): string { return 'X'; }
    public function features(): array { return ['oauth2','publish_text','publish_media_limited','analytics_limited']; }

    public function getAuthUrl(array $state = []): string
    {
        return 'https://twitter.com/i/oauth2/authorize?' . http_build_query([
            'response_type' => 'code',
            'client_id' => $this->setting('client_id'),
            'redirect_uri' => $this->redirectUri(),
            'scope' => implode(' ', $this->scopes(['tweet.read','tweet.write','users.read','offline.access'])),
            'state' => base64_encode(json_encode($state)),
            'code_challenge' => $this->setting('code_challenge', 'challenge'),
            'code_challenge_method' => $this->setting('code_challenge_method', 'plain'),
        ]);
    }

    public function configFields(): array
    {
        return array_merge(parent::configFields(), [
            'code_challenge' => ['label' => 'OAuth2 PKCE Code Challenge', 'type' => 'text', 'encrypted' => false, 'required' => false],
            'code_verifier' => ['label' => 'OAuth2 PKCE Code Verifier', 'type' => 'password', 'encrypted' => true, 'required' => false],
        ]);
    }

    public function handleCallback(array $payload): ConnectedAccountData
    {
        $token = $this->http->postForm('https://api.twitter.com/2/oauth2/token', [
            'grant_type' => 'authorization_code',
            'code' => $payload['code'] ?? null,
            'redirect_uri' => $this->redirectUri(),
            'client_id' => $this->setting('client_id'),
            'code_verifier' => $this->setting('code_verifier', 'challenge'),
        ], ['Authorization' => 'Basic ' . base64_encode($this->setting('client_id') . ':' . $this->setting('client_secret'))]);
        $accessToken = $token['access_token'] ?? null;
        $me = $this->http->get('https://api.twitter.com/2/users/me', ['user.fields' => 'profile_image_url,username,name'], ['Authorization' => 'Bearer ' . $accessToken]);
        $user = $me['data'] ?? [];

        return new ConnectedAccountData(
            providerKey: $this->key(),
            providerAccountId: (string) ($user['id'] ?? 'unknown'),
            name: $user['name'] ?? null,
            username: $user['username'] ?? null,
            avatar: $user['profile_image_url'] ?? null,
            accessToken: $accessToken,
            refreshToken: $token['refresh_token'] ?? null,
            expiresAt: isset($token['expires_in']) ? now()->addSeconds((int) $token['expires_in'])->toDateTimeString() : null,
            scopes: $this->scopes(),
            metadata: ['user' => $user]
        );
    }

    public function publish(SocialPostData $post): PublishResultData
    {
        $account = $this->account($post);
        $payload = ['text' => mb_substr($this->captionWithHashtags($post), 0, 280)];
        if (!empty($post->metadata['reply_to_tweet_id'])) {
            $payload['reply'] = ['in_reply_to_tweet_id' => $post->metadata['reply_to_tweet_id']];
        }
        $response = $this->http->postJson('https://api.twitter.com/2/tweets', $payload, [
            'Authorization' => 'Bearer ' . $account->access_token,
            'Content-Type' => 'application/json',
        ]);
        return new PublishResultData(true, $response['data']['id'] ?? null, 'X post published.', $response);
    }


    public function refreshToken(\Fanzly\SocialManager\Models\SocialAccount $account): \Fanzly\SocialManager\Models\SocialAccount
    {
        $token = $this->http->postForm('https://api.twitter.com/2/oauth2/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $account->refresh_token,
            'client_id' => $this->setting('client_id'),
        ], ['Authorization' => 'Basic ' . base64_encode($this->setting('client_id') . ':' . $this->setting('client_secret'))]);
        $account->update([
            'access_token' => $token['access_token'] ?? $account->access_token,
            'refresh_token' => $token['refresh_token'] ?? $account->refresh_token,
            'expires_at' => isset($token['expires_in']) ? now()->addSeconds((int) $token['expires_in']) : $account->expires_at,
            'status' => 'connected',
        ]);
        return $account->fresh();
    }

}
