<?php

namespace Fanzly\SocialManager\Services\AI;

use Fanzly\SocialManager\Models\SocialAiProviderSetting;
use Illuminate\Support\Facades\Crypt;

class AIProviderSettingsService
{
    public function get(string $provider, string $key, mixed $default = null): mixed
    {
        $setting = SocialAiProviderSetting::query()->where('provider_key', $provider)->where('key', $key)->first();
        if (! $setting) return $default;
        return $setting->is_encrypted && filled($setting->value) ? Crypt::decryptString($setting->value) : $setting->value;
    }

    public function set(string $provider, string $key, mixed $value, bool $encrypted = true): void
    {
        SocialAiProviderSetting::query()->updateOrCreate(
            ['provider_key' => $provider, 'key' => $key],
            ['value' => $encrypted && filled($value) ? Crypt::encryptString((string) $value) : $value, 'is_encrypted' => $encrypted]
        );
    }
}
