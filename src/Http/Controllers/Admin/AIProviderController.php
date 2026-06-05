<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Models\SocialAiProvider;
use Fanzly\SocialManager\Services\AI\AIProviderSettingsService;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class AIProviderController extends Controller
{
    public function index() { return view('social-manager::admin.ai-providers.index', ['providers' => SocialAiProvider::orderBy('name')->get()]); }
    public function edit(string $key) { return view('social-manager::admin.ai-providers.edit', ['provider' => SocialAiProvider::where('key',$key)->firstOrFail()]); }
    public function update(Request $request, string $key, AIProviderSettingsService $settings)
    {
        $provider = SocialAiProvider::where('key',$key)->firstOrFail();
        foreach (($provider->config_schema ?? []) as $field => $schema) {
            if ($request->filled($field)) $settings->set($key, $field, $request->input($field), (bool)($schema['encrypted'] ?? true));
        }
        $provider->update(['is_enabled' => $request->boolean('is_enabled')]);
        return back()->with('success', 'AI provider settings saved.');
    }
}
