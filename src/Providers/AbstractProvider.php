<?php

namespace Fanzly\SocialManager\Providers;

use Fanzly\SocialManager\Contracts\SocialProviderInterface;
use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Models\SocialAccount;
use Fanzly\SocialManager\Services\Http\SocialApiClient;
use Fanzly\SocialManager\Services\Settings\ProviderSettingsService;
use Illuminate\Support\Str;
use RuntimeException;

abstract class AbstractProvider implements SocialProviderInterface
{
    public function __construct(
        protected readonly ProviderSettingsService $settings,
        protected readonly SocialApiClient $http,
    ) {}

    protected function setting(string $key, mixed $default = null): mixed
    {
        return $this->settings->get($this->key(), $key, 'production', $default);
    }

    protected function scopes(array $defaults = []): array
    {
        $raw = (string) $this->setting('scopes', implode(',', $defaults));
        return array_values(array_filter(array_map('trim', preg_split('/[,\s]+/', $raw))));
    }

    protected function redirectUri(): string
    {
        return (string) $this->setting('redirect_uri', url(config('social-manager.route_prefix') . '/oauth/' . $this->key() . '/callback'));
    }

    protected function account(SocialPostData $post): SocialAccount
    {
        if (!$post->accountId) {
            throw new RuntimeException('social_account_id is required for publishing.');
        }

        return SocialAccount::query()
            ->whereKey($post->accountId)
            ->where('provider_key', $this->key())
            ->firstOrFail();
    }

    protected function captionWithHashtags(SocialPostData $post): string
    {
        $tags = collect($post->hashtags)
            ->map(fn ($tag) => Str::startsWith($tag, '#') ? $tag : '#' . ltrim((string) $tag, '#'))
            ->implode(' ');

        return trim((string) $post->caption . ($tags ? "\n\n" . $tags : ''));
    }

    protected function firstMediaUrl(SocialPostData $post): ?string
    {
        $first = $post->media[0] ?? null;
        if (is_string($first)) {
            return $first;
        }
        return is_array($first) ? ($first['url'] ?? $first['path'] ?? null) : null;
    }

    public function configFields(): array
    {
        return [
            'client_id' => ['label' => 'Client ID / App ID', 'type' => 'text', 'encrypted' => false, 'required' => false],
            'client_secret' => ['label' => 'Client Secret / App Secret', 'type' => 'password', 'encrypted' => true, 'required' => false],
            'redirect_uri' => ['label' => 'Redirect URI', 'type' => 'url', 'encrypted' => false, 'required' => false],
            'scopes' => ['label' => 'OAuth Scopes', 'type' => 'textarea', 'encrypted' => false, 'required' => false],
            'api_version' => ['label' => 'API Version', 'type' => 'text', 'encrypted' => false, 'required' => false],
        ];
    }

    protected function notImplementedPublish(SocialPostData $post): PublishResultData
    {
        return new PublishResultData(false, null, static::class . ' publish() is not implemented for this content type yet.', ['post' => $post]);
    }
}
