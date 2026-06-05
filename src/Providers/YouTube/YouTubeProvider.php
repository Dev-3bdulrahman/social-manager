<?php

namespace Fanzly\SocialManager\Providers\YouTube;

use Fanzly\SocialManager\Contracts\SupportsAnalytics;
use Fanzly\SocialManager\Contracts\SupportsOAuth;
use Fanzly\SocialManager\Contracts\SupportsPublishing;
use Fanzly\SocialManager\Contracts\SupportsTokenRefresh;
use Fanzly\SocialManager\DTOs\ConnectedAccountData;
use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Providers\AbstractProvider;
use GuzzleHttp\Client;
use RuntimeException;

class YouTubeProvider extends AbstractProvider implements SupportsOAuth, SupportsPublishing, SupportsAnalytics, SupportsTokenRefresh
{
    public function key(): string { return 'youtube'; }
    public function name(): string { return 'YouTube'; }
    public function features(): array { return ['oauth','publish_video','publish_short','analytics','comments']; }

    public function getAuthUrl(array $state = []): string
    {
        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id' => $this->setting('client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'access_type' => 'offline',
            'prompt' => 'consent',
            'state' => base64_encode(json_encode($state)),
            'scope' => implode(' ', $this->scopes(['https://www.googleapis.com/auth/youtube.upload','https://www.googleapis.com/auth/youtube.readonly','https://www.googleapis.com/auth/yt-analytics.readonly'])),
        ]);
    }

    public function handleCallback(array $payload): ConnectedAccountData
    {
        $token = $this->http->postForm('https://oauth2.googleapis.com/token', [
            'client_id' => $this->setting('client_id'),
            'client_secret' => $this->setting('client_secret'),
            'redirect_uri' => $this->redirectUri(),
            'grant_type' => 'authorization_code',
            'code' => $payload['code'] ?? null,
        ]);
        $accessToken = $token['access_token'] ?? null;
        $channels = $this->http->get('https://www.googleapis.com/youtube/v3/channels', [
            'part' => 'snippet,contentDetails,statistics',
            'mine' => 'true',
        ], ['Authorization' => 'Bearer ' . $accessToken]);
        $channel = $channels['items'][0] ?? [];
        $snippet = $channel['snippet'] ?? [];

        return new ConnectedAccountData(
            providerKey: $this->key(),
            providerAccountId: (string) ($channel['id'] ?? 'unknown'),
            name: $snippet['title'] ?? null,
            username: $snippet['customUrl'] ?? null,
            avatar: $snippet['thumbnails']['default']['url'] ?? null,
            accessToken: $accessToken,
            refreshToken: $token['refresh_token'] ?? null,
            expiresAt: isset($token['expires_in']) ? now()->addSeconds((int) $token['expires_in'])->toDateTimeString() : null,
            scopes: $this->scopes(),
            metadata: ['channel' => $channel]
        );
    }

    public function publish(SocialPostData $post): PublishResultData
    {
        $account = $this->account($post);
        $mediaUrl = $this->firstMediaUrl($post);
        if (!$mediaUrl) {
            throw new RuntimeException('YouTube publishing requires a local path or URL to a video file.');
        }
        $videoBytes = @file_get_contents($mediaUrl);
        if ($videoBytes === false) {
            throw new RuntimeException('Unable to read YouTube video media. Provide an accessible URL or local file path.');
        }

        $privacy = $post->metadata['privacy_status'] ?? 'private';
        $body = [
            'snippet' => [
                'title' => $post->title ?: mb_substr((string) $post->caption, 0, 90),
                'description' => $this->captionWithHashtags($post),
                'tags' => array_values($post->hashtags),
                'categoryId' => (string) ($post->metadata['category_id'] ?? '22'),
            ],
            'status' => [
                'privacyStatus' => $privacy,
                'selfDeclaredMadeForKids' => (bool) ($post->metadata['made_for_kids'] ?? false),
            ],
        ];

        $client = new Client(['timeout' => 300, 'http_errors' => false]);
        $response = $client->post('https://www.googleapis.com/upload/youtube/v3/videos?uploadType=multipart&part=snippet,status', [
            'headers' => ['Authorization' => 'Bearer ' . $account->access_token],
            'multipart' => [
                ['name' => 'metadata', 'contents' => json_encode($body), 'headers' => ['Content-Type' => 'application/json; charset=UTF-8']],
                ['name' => 'video', 'contents' => $videoBytes, 'headers' => ['Content-Type' => $post->metadata['mime_type'] ?? 'video/mp4']],
            ],
        ]);
        $decoded = json_decode((string) $response->getBody(), true) ?: ['raw_body' => (string) $response->getBody()];
        if ($response->getStatusCode() >= 400) {
            throw new RuntimeException($decoded['error']['message'] ?? 'YouTube upload failed.');
        }

        return new PublishResultData(true, $decoded['id'] ?? null, 'YouTube video uploaded.', $decoded);
    }


    public function metrics(string $providerPostId, ?\Fanzly\SocialManager\Models\SocialPost $post = null): array
    {
        $account = $post?->account;
        if (!$account) return [];
        $data = $this->http->get('https://www.googleapis.com/youtube/v3/videos', [
            'part' => 'statistics',
            'id' => $providerPostId,
        ], ['Authorization' => 'Bearer ' . $account->access_token]);
        $stats = $data['items'][0]['statistics'] ?? [];
        return [
            'views' => (int) ($stats['viewCount'] ?? 0),
            'likes' => (int) ($stats['likeCount'] ?? 0),
            'comments' => (int) ($stats['commentCount'] ?? 0),
            'shares' => 0,
            'saves' => 0,
            'raw' => $data,
        ];
    }



    public function refreshToken(\Fanzly\SocialManager\Models\SocialAccount $account): \Fanzly\SocialManager\Models\SocialAccount
    {
        $token = $this->http->postForm('https://oauth2.googleapis.com/token', [
            'client_id' => $this->setting('client_id'),
            'client_secret' => $this->setting('client_secret'),
            'refresh_token' => $account->refresh_token,
            'grant_type' => 'refresh_token',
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
