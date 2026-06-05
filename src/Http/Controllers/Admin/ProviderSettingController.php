<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\Services\Settings\ProviderSettingsService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProviderSettingController extends Controller
{
    public function edit(string $key, ProviderRegistry $registry)
    {
        $provider = $registry->make($key);
        return view('social-manager::admin.settings.edit', compact('provider'));
    }

    public function update(string $key, Request $request, ProviderRegistry $registry, ProviderSettingsService $settings)
    {
        $provider = $registry->make($key);
        foreach ($provider->configFields() as $fieldKey => $schema) {
            if ($request->has($fieldKey)) {
                $settings->set($key, $fieldKey, $request->input($fieldKey), (bool)($schema['encrypted'] ?? true));
            }
        }
        return back()->with('status', 'Settings saved securely.');
    }
}
