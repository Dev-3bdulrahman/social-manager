<?php

return [
    'route_prefix' => env('SOCIAL_MANAGER_ROUTE_PREFIX', 'social'),
    'middleware' => ['web', 'auth'],
    'api_middleware' => ['api', 'auth:sanctum'],
    'layout' => env('SOCIAL_MANAGER_LAYOUT', 'layouts.app'),
    'content_section' => env('SOCIAL_MANAGER_CONTENT_SECTION', 'content'),
    'oauth_success_redirect' => env('SOCIAL_MANAGER_OAUTH_SUCCESS_REDIRECT', '/social/admin/accounts'),
    'queue' => env('SOCIAL_MANAGER_QUEUE', 'default'),
    'default_environment' => env('SOCIAL_MANAGER_ENVIRONMENT', 'production'),
    'media_disk' => env('SOCIAL_MANAGER_MEDIA_DISK', 'public'),
    'media_path' => env('SOCIAL_MANAGER_MEDIA_PATH', 'social-manager'),
    'max_upload_kb' => env('SOCIAL_MANAGER_MAX_UPLOAD_KB', 102400),
    'default_requires_approval' => env('SOCIAL_MANAGER_REQUIRES_APPROVAL', true),
    'publish_rate_limit' => env('SOCIAL_MANAGER_PUBLISH_RATE_LIMIT', 60),
    'openai' => ['model' => env('SOCIAL_MANAGER_OPENAI_MODEL', 'gpt-4.1-mini')],
    'providers' => [
        Fanzly\SocialManager\Providers\Meta\FacebookProvider::class,
        Fanzly\SocialManager\Providers\Meta\InstagramProvider::class,
        Fanzly\SocialManager\Providers\YouTube\YouTubeProvider::class,
        Fanzly\SocialManager\Providers\TikTok\TikTokProvider::class,
        Fanzly\SocialManager\Providers\LinkedIn\LinkedInProvider::class,
        Fanzly\SocialManager\Providers\X\XProvider::class,
        Fanzly\SocialManager\Providers\Pinterest\PinterestProvider::class,
        Fanzly\SocialManager\Providers\Telegram\TelegramProvider::class,
        Fanzly\SocialManager\Providers\OpenAI\OpenAIProvider::class,
    ],
    'status' => [
        'draft' => 'Draft',
        'approved' => 'Approved',
        'scheduled' => 'Scheduled',
        'publishing' => 'Publishing',
        'published' => 'Published',
        'failed' => 'Failed',
        'cancelled' => 'Cancelled',
    ],

    'default_ai_provider' => env('SOCIAL_MANAGER_AI_PROVIDER', 'openai'),

    'ai_providers' => [
        'openai' => ['driver' => \Fanzly\SocialManager\Services\AI\Providers\OpenAIProvider::class],
        'claude' => ['driver' => \Fanzly\SocialManager\Services\AI\Providers\ClaudeProvider::class],
        'gemini' => ['driver' => \Fanzly\SocialManager\Services\AI\Providers\GeminiProvider::class],
        'openai_compatible' => ['driver' => \Fanzly\SocialManager\Services\AI\Providers\GenericOpenAICompatibleProvider::class],
    ],

    'tenant_column' => env('SOCIAL_MANAGER_TENANT_COLUMN', 'workspace_id'),
    'security' => [
        'webhook_signature_header' => 'X-Fanzly-Signature',
        'api_key_header' => 'X-Fanzly-Api-Key',
    ],
];
