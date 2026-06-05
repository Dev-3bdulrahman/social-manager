<?php

namespace Fanzly\SocialManager\Http\Controllers\Api;

use Fanzly\SocialManager\Core\ProviderRegistry;
use Illuminate\Routing\Controller;

class ProviderController extends Controller
{
    public function index(ProviderRegistry $registry): array
    {
        return collect($registry->all())->map(fn ($provider) => [
            'key' => $provider->key(),
            'name' => $provider->name(),
            'features' => $provider->features(),
            'config_fields' => $provider->configFields(),
        ])->values()->all();
    }
}
