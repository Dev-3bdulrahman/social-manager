<?php

namespace Fanzly\SocialManager\Http\Controllers\Web;

use Fanzly\SocialManager\Contracts\SupportsOAuth;
use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\Models\SocialAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use RuntimeException;

class OAuthController extends Controller
{
    public function redirect(string $provider, Request $request, ProviderRegistry $registry): RedirectResponse
    {
        $driver = $registry->make($provider);
        if (!$driver instanceof SupportsOAuth) {
            throw new RuntimeException("Provider [{$provider}] does not support OAuth.");
        }

        return redirect()->away($driver->getAuthUrl([
            'user_id' => $request->user()?->getAuthIdentifier(),
            'intended' => $request->query('intended'),
        ]));
    }

    public function callback(string $provider, Request $request, ProviderRegistry $registry): RedirectResponse
    {
        $driver = $registry->make($provider);
        if (!$driver instanceof SupportsOAuth) {
            throw new RuntimeException("Provider [{$provider}] does not support OAuth.");
        }

        $connected = $driver->handleCallback($request->all());
        $userId = $request->user()?->getAuthIdentifier();
        if (!$userId && $request->filled('state')) {
            $state = json_decode(base64_decode((string) $request->query('state')), true) ?: [];
            $userId = $state['user_id'] ?? null;
        }
        if (!$userId) {
            throw new RuntimeException('Authenticated user was not found while saving social account.');
        }

        SocialAccount::query()->updateOrCreate(
            [
                'user_id' => $userId,
                'provider_key' => $connected->providerKey,
                'provider_account_id' => $connected->providerAccountId,
            ],
            [
                'account_type' => $connected->metadata['account_type'] ?? 'profile',
                'name' => $connected->name,
                'username' => $connected->username,
                'avatar' => $connected->avatar,
                'access_token' => $connected->accessToken,
                'refresh_token' => $connected->refreshToken,
                'expires_at' => $connected->expiresAt,
                'scopes' => $connected->scopes,
                'metadata' => $connected->metadata,
                'status' => 'connected',
            ]
        );

        return redirect(config('social-manager.oauth_success_redirect', '/' . config('social-manager.route_prefix') . '/admin/providers'))
            ->with('status', ucfirst($provider) . ' connected successfully.');
    }
}
