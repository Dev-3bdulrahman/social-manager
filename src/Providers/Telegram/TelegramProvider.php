<?php

namespace Fanzly\SocialManager\Providers\Telegram;

use Fanzly\SocialManager\Contracts\SupportsPublishing;
use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;
use Fanzly\SocialManager\Providers\AbstractProvider;
use RuntimeException;

class TelegramProvider extends AbstractProvider implements SupportsPublishing
{
    public function key(): string { return 'telegram'; }
    public function name(): string { return 'Telegram'; }
    public function features(): array { return ['bot_token','publish_channel','publish_photo','publish_video','analytics_limited']; }

    public function configFields(): array
    {
        return [
            'bot_token' => ['label' => 'Telegram Bot Token', 'type' => 'password', 'encrypted' => true, 'required' => true],
            'default_chat_id' => ['label' => 'Default Chat/Channel ID', 'type' => 'text', 'encrypted' => false, 'required' => false],
        ];
    }

    public function publish(SocialPostData $post): PublishResultData
    {
        $token = $this->setting('bot_token');
        if (!$token) {
            throw new RuntimeException('Telegram bot_token setting is required.');
        }
        $account = $post->accountId ? $this->account($post) : null;
        $chatId = $post->metadata['chat_id'] ?? $account?->provider_account_id ?? $this->setting('default_chat_id');
        if (!$chatId) {
            throw new RuntimeException('Telegram chat_id is required in metadata, account, or default_chat_id setting.');
        }
        $mediaUrl = $this->firstMediaUrl($post);
        $caption = $this->captionWithHashtags($post);
        $base = 'https://api.telegram.org/bot' . $token . '/';

        if (in_array($post->type, ['image','photo'], true) && $mediaUrl) {
            $response = $this->http->postForm($base . 'sendPhoto', ['chat_id' => $chatId, 'photo' => $mediaUrl, 'caption' => $caption]);
        } elseif ($post->type === 'video' && $mediaUrl) {
            $response = $this->http->postForm($base . 'sendVideo', ['chat_id' => $chatId, 'video' => $mediaUrl, 'caption' => $caption]);
        } else {
            $response = $this->http->postForm($base . 'sendMessage', ['chat_id' => $chatId, 'text' => $caption, 'disable_web_page_preview' => false]);
        }

        return new PublishResultData((bool) ($response['ok'] ?? true), (string) ($response['result']['message_id'] ?? ''), 'Telegram message sent.', $response);
    }
}
