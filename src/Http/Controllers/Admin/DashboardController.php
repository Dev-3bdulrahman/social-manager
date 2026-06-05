<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\Models\SocialAccount;
use Fanzly\SocialManager\Models\SocialPost;
use Fanzly\SocialManager\Models\SocialProvider;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function __invoke(ProviderRegistry $registry)
    {
        foreach ($registry->all() as $driver) {
            SocialProvider::query()->firstOrCreate(['key' => $driver->key()], [
                'name' => $driver->name(),
                'driver_class' => get_class($driver),
                'features' => $driver->features(),
                'config_schema' => $driver->configFields(),
                'is_enabled' => false,
            ]);
        }
        $stats = [
            'providers' => SocialProvider::query()->count(),
            'enabled_providers' => SocialProvider::query()->where('is_enabled', true)->count(),
            'accounts' => SocialAccount::query()->count(),
            'drafts' => SocialPost::query()->where('status', 'draft')->count(),
            'scheduled' => SocialPost::query()->whereIn('status', ['approved','scheduled'])->count(),
            'published' => SocialPost::query()->where('status', 'published')->count(),
            'failed' => SocialPost::query()->where('status', 'failed')->count(),
        ];
        $latestPosts = SocialPost::query()->with('account')->latest()->limit(8)->get();
        $accounts = SocialAccount::query()->latest()->limit(6)->get();
        return view('social-manager::admin.dashboard', compact('stats', 'latestPosts', 'accounts'));
    }
}
