<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\Models\SocialAccount;
use Fanzly\SocialManager\Models\SocialProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;

class AccountController extends Controller
{
    public function index(ProviderRegistry $registry)
    {
        $accounts = SocialAccount::query()->latest()->paginate(20);
        $providers = SocialProvider::query()->where('is_enabled', true)->orderBy('name')->get();
        return view('social-manager::admin.accounts.index', compact('accounts', 'providers'));
    }

    public function destroy(SocialAccount $account): RedirectResponse
    {
        $account->update(['status' => 'disconnected']);
        return back()->with('status', 'Account disconnected.');
    }
}
