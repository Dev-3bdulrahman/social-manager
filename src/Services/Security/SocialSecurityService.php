<?php

namespace Fanzly\SocialManager\Services\Security;

use Fanzly\SocialManager\Models\SocialApiKey;
use Fanzly\SocialManager\Models\SocialSecurityEvent;
use Illuminate\Support\Str;

class SocialSecurityService
{
    public function record(string $event, array $metadata = []): void
    {
        SocialSecurityEvent::create([
            'workspace_id' => $metadata['workspace_id'] ?? null,
            'user_id' => auth()->id(),
            'event' => $event,
            'ip' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
            'metadata' => $metadata,
        ]);
    }

    public function createApiKey(string $name, ?int $workspaceId = null, array $abilities = ['*']): array
    {
        $plain = 'fsm_'.Str::random(48);
        $row = SocialApiKey::create([
            'workspace_id' => $workspaceId,
            'user_id' => auth()->id(),
            'name' => $name,
            'prefix' => substr($plain, 0, 12),
            'token_hash' => hash('sha256', $plain),
            'abilities' => $abilities,
        ]);
        return ['plain_text_token' => $plain, 'api_key' => $row];
    }
}
