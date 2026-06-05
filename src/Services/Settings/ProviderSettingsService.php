<?php

namespace Fanzly\SocialManager\Services\Settings;

use Fanzly\SocialManager\Models\SocialProviderSetting;
use Illuminate\Support\Facades\Crypt;

class ProviderSettingsService
{
    public function get(string $providerKey, string $key, string $environment = 'production', mixed $default = null): mixed
    {
        $setting = SocialProviderSetting::query()
            ->where('provider_key', $providerKey)
            ->where('environment', $environment)
            ->where('key', $key)
            ->where('is_active', true)
            ->first();

        if (!$setting) {
            return $default;
        }

        return $setting->is_encrypted && $setting->value
            ? Crypt::decryptString($setting->value)
            : $setting->value;
    }

    public function set(string $providerKey, string $key, ?string $value, bool $encrypted = true, string $environment = 'production'): SocialProviderSetting
    {
        return SocialProviderSetting::query()->updateOrCreate(
            ['provider_key' => $providerKey, 'environment' => $environment, 'key' => $key],
            ['value' => $encrypted && $value ? Crypt::encryptString($value) : $value, 'is_encrypted' => $encrypted, 'is_active' => true]
        );
    }
}
