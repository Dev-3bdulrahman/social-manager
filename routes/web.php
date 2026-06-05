<?php

use Fanzly\SocialManager\Http\Controllers\Admin\AccountController;
use Fanzly\SocialManager\Http\Controllers\Admin\AnalyticsController;
use Fanzly\SocialManager\Http\Controllers\Admin\DashboardController;
use Fanzly\SocialManager\Http\Controllers\Admin\PostController;
use Fanzly\SocialManager\Http\Controllers\Admin\ProviderController;
use Fanzly\SocialManager\Http\Controllers\Admin\ProviderSettingController;
use Fanzly\SocialManager\Http\Controllers\Web\OAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware(config('social-manager.middleware'))
    ->prefix(config('social-manager.route_prefix') . '/admin')
    ->name('social-manager.admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/providers', [ProviderController::class, 'index'])->name('providers.index');
        Route::post('/providers/{key}/toggle', [ProviderController::class, 'toggle'])->name('providers.toggle');
        Route::get('/providers/{key}/settings', [ProviderSettingController::class, 'edit'])->name('providers.settings.edit');
        Route::post('/providers/{key}/settings', [ProviderSettingController::class, 'update'])->name('providers.settings.update');
        Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
        Route::delete('/accounts/{account}', [AccountController::class, 'destroy'])->name('accounts.destroy');
        Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
        Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
        Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
        Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::post('/posts/{post}/publish-now', [PostController::class, 'publishNow'])->name('posts.publish-now');
        Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

        Route::get('/calendar', [\Fanzly\SocialManager\Http\Controllers\Admin\CalendarController::class, 'index'])->name('calendar.index');
        Route::get('/media', [\Fanzly\SocialManager\Http\Controllers\Admin\MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [\Fanzly\SocialManager\Http\Controllers\Admin\MediaController::class, 'store'])->name('media.store');
        Route::delete('/media/{media}', [\Fanzly\SocialManager\Http\Controllers\Admin\MediaController::class, 'destroy'])->name('media.destroy');
        Route::get('/inbox', [\Fanzly\SocialManager\Http\Controllers\Admin\InboxController::class, 'index'])->name('inbox.index');
        Route::post('/inbox/{message}/resolve', [\Fanzly\SocialManager\Http\Controllers\Admin\InboxController::class, 'resolve'])->name('inbox.resolve');
        Route::get('/notifications', [\Fanzly\SocialManager\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/read', [\Fanzly\SocialManager\Http\Controllers\Admin\NotificationController::class, 'markRead'])->name('notifications.read');
        Route::get('/workspaces', [\Fanzly\SocialManager\Http\Controllers\Admin\WorkspaceController::class, 'index'])->name('workspaces.index');
        Route::post('/workspaces', [\Fanzly\SocialManager\Http\Controllers\Admin\WorkspaceController::class, 'store'])->name('workspaces.store');
        Route::get('/approvals', [\Fanzly\SocialManager\Http\Controllers\Admin\ApprovalController::class, 'index'])->name('approvals.index');
        Route::post('/approvals/{post}/approve', [\Fanzly\SocialManager\Http\Controllers\Admin\ApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('/approvals/{post}/reject', [\Fanzly\SocialManager\Http\Controllers\Admin\ApprovalController::class, 'reject'])->name('approvals.reject');
        Route::get('/ai', [\Fanzly\SocialManager\Http\Controllers\Admin\AIController::class, 'index'])->name('ai.index');
        Route::post('/ai/generate-plan', [\Fanzly\SocialManager\Http\Controllers\Admin\AIController::class, 'generatePlan'])->name('ai.generate-plan');
        Route::get('/logs', [\Fanzly\SocialManager\Http\Controllers\Admin\LogController::class, 'index'])->name('logs.index');
        Route::get('/usage', [\Fanzly\SocialManager\Http\Controllers\Admin\UsageController::class, 'index'])->name('usage.index');

    });

Route::middleware(config('social-manager.middleware'))
    ->prefix(config('social-manager.route_prefix') . '/oauth')
    ->name('social-manager.oauth.')
    ->group(function () {
        Route::get('/{provider}/redirect', [OAuthController::class, 'redirect'])->name('redirect');
        Route::get('/{provider}/callback', [OAuthController::class, 'callback'])->name('callback');
    });


Route::post(config('social-manager.route_prefix') . '/webhooks/{provider}', [\Fanzly\SocialManager\Http\Controllers\Web\WebhookController::class, 'handle'])
    ->name('social-manager.webhooks.handle');

Route::middleware(config('social-manager.middleware'))
    ->prefix(config('social-manager.route_prefix') . '/admin')
    ->name('social-manager.admin.')
    ->group(function () {
        Route::get('/ai-providers', [\Fanzly\SocialManager\Http\Controllers\Admin\AIProviderController::class, 'index'])->name('ai-providers.index');
        Route::get('/ai-providers/{key}', [\Fanzly\SocialManager\Http\Controllers\Admin\AIProviderController::class, 'edit'])->name('ai-providers.edit');
        Route::post('/ai-providers/{key}', [\Fanzly\SocialManager\Http\Controllers\Admin\AIProviderController::class, 'update'])->name('ai-providers.update');
        Route::resource('/prompts', \Fanzly\SocialManager\Http\Controllers\Admin\PromptController::class)->except(['show','destroy']);
        Route::get('/brand-voices', [\Fanzly\SocialManager\Http\Controllers\Admin\BrandVoiceController::class, 'index'])->name('brand-voices.index');
        Route::post('/brand-voices', [\Fanzly\SocialManager\Http\Controllers\Admin\BrandVoiceController::class, 'store'])->name('brand-voices.store');
        Route::get('/knowledge', [\Fanzly\SocialManager\Http\Controllers\Admin\KnowledgeBaseController::class, 'index'])->name('knowledge.index');
        Route::post('/knowledge', [\Fanzly\SocialManager\Http\Controllers\Admin\KnowledgeBaseController::class, 'store'])->name('knowledge.store');
        Route::get('/competitors', [\Fanzly\SocialManager\Http\Controllers\Admin\CompetitorController::class, 'index'])->name('competitors.index');
        Route::post('/competitors', [\Fanzly\SocialManager\Http\Controllers\Admin\CompetitorController::class, 'store'])->name('competitors.store');
        Route::get('/trends', [\Fanzly\SocialManager\Http\Controllers\Admin\TrendController::class, 'index'])->name('trends.index');
        Route::post('/trends', [\Fanzly\SocialManager\Http\Controllers\Admin\TrendController::class, 'store'])->name('trends.store');
        Route::get('/workflows', [\Fanzly\SocialManager\Http\Controllers\Admin\WorkflowController::class, 'index'])->name('workflows.index');
        Route::post('/workflows', [\Fanzly\SocialManager\Http\Controllers\Admin\WorkflowController::class, 'store'])->name('workflows.store');
        Route::get('/security', [\Fanzly\SocialManager\Http\Controllers\Admin\SecurityController::class, 'index'])->name('security.index');
        Route::post('/security/api-keys', [\Fanzly\SocialManager\Http\Controllers\Admin\SecurityController::class, 'store'])->name('security.api-keys.store');
    });
