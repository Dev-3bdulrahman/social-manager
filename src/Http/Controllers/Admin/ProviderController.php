<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\Models\SocialProvider;
use Illuminate\Routing\Controller;

class ProviderController extends Controller
{
    public function index(ProviderRegistry $registry)
    {
        $providers = collect($registry->all())->map(function ($provider) {
            return SocialProvider::query()->firstOrCreate(
                ['key' => $provider->key()],
                [
                    'name' => $provider->name(),
                    'driver_class' => get_class($provider),
                    'features' => $provider->features(),
                    'config_schema' => $provider->configFields(),
                    'is_enabled' => false,
                ]
            );
        });

        return view('social-manager::admin.providers.index', compact('providers'));
    }

    public function toggle(string $key)
    {
        $provider = SocialProvider::query()->where('key', $key)->firstOrFail();
        $provider->update(['is_enabled' => !$provider->is_enabled]);
        return back()->with('status', 'Provider updated.');
    }
}
