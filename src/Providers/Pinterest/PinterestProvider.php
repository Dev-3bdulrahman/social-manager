<?php

namespace Fanzly\SocialManager\Providers\Pinterest;

use Fanzly\SocialManager\Contracts\SupportsOAuth;
use Fanzly\SocialManager\Contracts\SupportsPublishing;
use Fanzly\SocialManager\Contracts\SupportsTokenRefresh;
use Fanzly\SocialManager\DTOs\ConnectedAccountData;
use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Providers\AbstractProvider;
use RuntimeException;

class PinterestProvider extends AbstractProvider implements SupportsOAuth, SupportsPublishing, SupportsTokenRefresh
{
    public function key(): string { return 'pinterest'; }
    public function name(): string { return 'Pinterest'; }
    public function features(): array { return ['oauth','publish_pin','publish_image','analytics']; }

    public function getAuthUrl(array $state = []): string
    {
        return 'https://www.pinterest.com/oauth/?' . http_build_query([
            'client_id' => $this->setting('client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => implode(',', $this->scopes(['user_accounts:read','pins:read','pins:write','boards:read'])),
            'state' => base64_encode(json_encode($state)),
        ]);
    }

    public function handleCallback(array $payload): ConnectedAccountData
    {
        $token = $this->http->postForm('https://api.pinterest.com/v5/oauth/token', [
            'grant_type' => 'authorization_code',
            'code' => $payload['code'] ?? null,
            'redirect_uri' => $this->redirectUri(),
        ], ['Authorization' => 'Basic ' . base64_encode($this->setting('client_id') . ':' . $this->setting('client_secret'))]);
        $accessToken = $token['access_token'] ?? null;
        $me = $this->http->get('https://api.pinterest.com/v5/user_account', [], ['Authorization' => 'Bearer ' . $accessToken]);

        return new ConnectedAccountData(
            providerKey: $this->key(),
            providerAccountId: (string) ($me['username'] ?? $me['account_type'] ?? 'pinterest'),
            name: $me['username'] ?? null,
            username: $me['username'] ?? null,
            avatar: $me['profile_image'] ?? null,
            accessToken: $accessToken,
            refreshToken: $token['refresh_token'] ?? null,
            expiresAt: isset($token['expires_in']) ? now()->addSeconds((int) $token['expires_in'])->toDateTimeString() : null,
            scopes: $this->scopes(),
            metadata: ['user' => $me]
        );
    }

    public function publish(SocialPostData $post): PublishResultData
    {
        $account = $this->account($post);
        $mediaUrl = $this->firstMediaUrl($post);
        $boardId = $post->metadata['board_id'] ?? $account->metadata['default_board_id'] ?? null;
        if (!$boardId || !$mediaUrl) {
            throw new RuntimeException('Pinterest publishing requires metadata.board_id and an image URL.');
        }
        $response = $this->http->postJson('https://api.pinterest.com/v5/pins', [
            'board_id' => $boardId,
            'title' => $post->title ?: mb_substr((string) $post->caption, 0, 90),
            'description' => $this->captionWithHashtags($post),
            'link' => $post->metadata['link'] ?? null,
            'media_source' => ['source_type' => 'image_url', 'url' => $mediaUrl],
        ], ['Authorization' => 'Bearer ' . $account->access_token, 'Content-Type' => 'application/json']);

        return new PublishResultData(true, $response['id'] ?? null, 'Pinterest pin created.', $response);
    }


    public function refreshToken(\Fanzly\SocialManager\Models\SocialAccount $account): \Fanzly\SocialManager\Models\SocialAccount
    {
        $token = $this->http->postForm('https://api.pinterest.com/v5/oauth/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $account->refresh_token,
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
