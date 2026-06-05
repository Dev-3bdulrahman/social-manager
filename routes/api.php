<?php

use Fanzly\SocialManager\Http\Controllers\Api\ProviderController;
use Fanzly\SocialManager\Http\Controllers\Api\PostController;
use Fanzly\SocialManager\Http\Controllers\Api\AnalyticsController;
use Fanzly\SocialManager\Http\Controllers\Api\AIController;
use Illuminate\Support\Facades\Route;

Route::middleware(config('social-manager.api_middleware'))
    ->prefix('api/' . config('social-manager.route_prefix'))
    ->name('social-manager.api.')
    ->group(function () {
        Route::get('/providers', [ProviderController::class, 'index']);
        Route::apiResource('/posts', PostController::class)->only(['index','store','show']);
        Route::get('/analytics', [AnalyticsController::class, 'index']);
        Route::post('/ai/generate', [AIController::class, 'generate']);
    });
