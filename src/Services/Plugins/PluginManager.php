<?php

namespace Fanzly\SocialManager\Services\Plugins;

use Fanzly\SocialManager\Models\SocialPlugin;

class PluginManager
{
    public function enabled(): array
    {
        return SocialPlugin::query()->where('is_enabled', true)->get()->all();
    }

    public function register(array $manifest): SocialPlugin
    {
        return SocialPlugin::updateOrCreate(['key' => $manifest['key']], [
            'name' => $manifest['name'] ?? $manifest['key'],
            'version' => $manifest['version'] ?? '1.0.0',
            'service_provider' => $manifest['service_provider'] ?? null,
            'manifest' => $manifest,
            'is_enabled' => $manifest['is_enabled'] ?? false,
        ]);
    }
}
