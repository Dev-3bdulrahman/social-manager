<?php

namespace Fanzly\SocialManager;

use Fanzly\SocialManager\Console\CollectMetricsCommand;
use Fanzly\SocialManager\Console\InstallSocialManagerCommand;
use Fanzly\SocialManager\Console\PublishScheduledPostsCommand;
use Fanzly\SocialManager\Console\RefreshTokensCommand;
use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\Core\SocialManager;
use Fanzly\SocialManager\Services\Analytics\SocialMetricsCollector;
use Fanzly\SocialManager\Services\Webhooks\WebhookProcessor;
use Fanzly\SocialManager\Services\RateLimit\SocialRateLimiter;
use Fanzly\SocialManager\Services\Notifications\SocialNotificationService;
use Fanzly\SocialManager\Services\Media\MediaLibraryService;
use Fanzly\SocialManager\Services\AI\AICreditsService;
use Fanzly\SocialManager\Services\Logging\SocialActivityLogger;
use Fanzly\SocialManager\Services\Publishing\SocialPublisher;
use Fanzly\SocialManager\Services\Settings\ProviderSettingsService;
use Fanzly\SocialManager\Services\Tokens\SocialTokenManager;
use Illuminate\Support\ServiceProvider;
use Fanzly\SocialManager\Services\AI\AIManager;
use Fanzly\SocialManager\Services\AI\AIProviderSettingsService;
use Fanzly\SocialManager\Services\AI\PromptRenderer;
use Fanzly\SocialManager\Services\AI\ContentScoringService;
use Fanzly\SocialManager\Services\Intelligence\CompetitorIntelligenceService;
use Fanzly\SocialManager\Services\Intelligence\TrendEngineService;
use Fanzly\SocialManager\Services\Security\SocialSecurityService;
use Fanzly\SocialManager\Services\Plugins\PluginManager;
use Fanzly\SocialManager\Services\Workflows\WorkflowRunner;


class SocialManagerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/social-manager.php', 'social-manager');

        $this->app->singleton(ProviderSettingsService::class);
        $this->app->singleton(SocialActivityLogger::class);
        $this->app->singleton(ProviderRegistry::class, fn ($app) => new ProviderRegistry($app));
        $this->app->singleton(SocialManager::class);
        $this->app->singleton(SocialTokenManager::class);
        $this->app->singleton(SocialMetricsCollector::class);
        $this->app->singleton(SocialPublisher::class);
        $this->app->singleton(WebhookProcessor::class);
        $this->app->singleton(SocialRateLimiter::class);
        $this->app->singleton(SocialNotificationService::class);
        $this->app->singleton(MediaLibraryService::class);
        $this->app->singleton(AICreditsService::class);
        $this->app->singleton(AIProviderSettingsService::class);
        $this->app->singleton(AIManager::class);
        $this->app->singleton(PromptRenderer::class);
        $this->app->singleton(ContentScoringService::class);
        $this->app->singleton(CompetitorIntelligenceService::class);
        $this->app->singleton(TrendEngineService::class);
        $this->app->singleton(SocialSecurityService::class);
        $this->app->singleton(PluginManager::class);
        $this->app->singleton(WorkflowRunner::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../routes/api.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'social-manager');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        $this->publishes([__DIR__ . '/../config/social-manager.php' => config_path('social-manager.php')], 'fanzly-social-manager-config');
        $this->publishes([__DIR__ . '/../database/migrations' => database_path('migrations')], 'fanzly-social-manager-migrations');
        $this->publishes([__DIR__ . '/../resources/views' => resource_path('views/vendor/social-manager')], 'fanzly-social-manager-views');

        if ($this->app->runningInConsole()) {
            $this->commands([InstallSocialManagerCommand::class, PublishScheduledPostsCommand::class, CollectMetricsCommand::class, RefreshTokensCommand::class]);
        }
    }
}
