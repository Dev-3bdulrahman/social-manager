<?php

namespace Fanzly\SocialManager\Providers\TikTok;

use Fanzly\SocialManager\Contracts\SupportsOAuth;
use Fanzly\SocialManager\Contracts\SupportsPublishing;
use Fanzly\SocialManager\Contracts\SupportsTokenRefresh;
use Fanzly\SocialManager\DTOs\ConnectedAccountData;
use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Providers\AbstractProvider;
use RuntimeException;

class TikTokProvider extends AbstractProvider implements SupportsOAuth, SupportsPublishing, SupportsTokenRefresh
{
    public function key(): string { return 'tiktok'; }
    public function name(): string { return 'TikTok'; }
    public function features(): array { return ['oauth','publish_video','publish_photo','analytics']; }

    public function getAuthUrl(array $state = []): string
    {
        return 'https://www.tiktok.com/v2/auth/authorize/?' . http_build_query([
            'client_key' => $this->setting('client_id'),
            'response_type' => 'code',
            'scope' => implode(',', $this->scopes(['user.info.basic','video.publish','video.upload'])),
            'redirect_uri' => $this->redirectUri(),
            'state' => base64_encode(json_encode($state)),
        ]);
    }

    public function handleCallback(array $payload): ConnectedAccountData
    {
        $token = $this->http->postForm('https://open.tiktokapis.com/v2/oauth/token/', [
            'client_key' => $this->setting('client_id'),
            'client_secret' => $this->setting('client_secret'),
            'code' => $payload['code'] ?? null,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $this->redirectUri(),
        ]);
        $accessToken = $token['access_token'] ?? null;
        $me = $this->http->get('https://open.tiktokapis.com/v2/user/info/', ['fields' => 'open_id,union_id,avatar_url,display_name'], ['Authorization' => 'Bearer ' . $accessToken]);
        $user = $me['data']['user'] ?? [];

        return new ConnectedAccountData(
            providerKey: $this->key(),
            providerAccountId: (string) ($user['open_id'] ?? 'unknown'),
            name: $user['display_name'] ?? null,
            username: null,
            avatar: $user['avatar_url'] ?? null,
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
        $mediaUrl = $this->firstMediaUrl($post);
        if (!$mediaUrl) {
            throw new RuntimeException('TikTok direct post requires a video URL or file path.');
        }
        $videoBytes = @file_get_contents($mediaUrl);
        if ($videoBytes === false) {
            throw new RuntimeException('Unable to read TikTok media file.');
        }

        $init = $this->http->postJson('https://open.tiktokapis.com/v2/post/publish/video/init/', [
            'post_info' => [
                'title' => $this->captionWithHashtags($post),
                'privacy_level' => $post->metadata['privacy_level'] ?? 'SELF_ONLY',
                'disable_duet' => (bool) ($post->metadata['disable_duet'] ?? false),
                'disable_comment' => (bool) ($post->metadata['disable_comment'] ?? false),
                'disable_stitch' => (bool) ($post->metadata['disable_stitch'] ?? false),
                'video_cover_timestamp_ms' => (int) ($post->metadata['cover_timestamp_ms'] ?? 1000),
            ],
            'source_info' => [
                'source' => 'FILE_UPLOAD',
                'video_size' => strlen($videoBytes),
                'chunk_size' => strlen($videoBytes),
                'total_chunk_count' => 1,
            ],
        ], ['Authorization' => 'Bearer ' . $account->access_token, 'Content-Type' => 'application/json; charset=UTF-8']);

        $uploadUrl = $init['data']['upload_url'] ?? null;
        $publishId = $init['data']['publish_id'] ?? null;
        if (!$uploadUrl) {
            throw new RuntimeException('TikTok did not return an upload_url.');
        }

        $upload = $this->http->putBinary($uploadUrl, $videoBytes, [
            'Content-Type' => 'video/mp4',
            'Content-Range' => 'bytes 0-' . (strlen($videoBytes) - 1) . '/' . strlen($videoBytes),
        ]);

        return new PublishResultData(true, $publishId, 'TikTok upload initialized. Poll TikTok status endpoint for final result.', ['init' => $init, 'upload' => $upload]);
    }


    public function refreshToken(\Fanzly\SocialManager\Models\SocialAccount $account): \Fanzly\SocialManager\Models\SocialAccount
    {
        $token = $this->http->postForm('https://open.tiktokapis.com/v2/oauth/token/', [
            'client_key' => $this->setting('client_id'),
            'client_secret' => $this->setting('client_secret'),
            'grant_type' => 'refresh_token',
            'refresh_token' => $account->refresh_token,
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
