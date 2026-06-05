<?php

namespace Fanzly\SocialManager\Services\Logging;

use Fanzly\SocialManager\Models\SocialActivityLog;
use Illuminate\Database\Eloquent\Model;

class SocialActivityLogger
{
    public function log(string $event, ?string $message = null, array $context = [], string $level = 'info', ?Model $loggable = null, ?int $userId = null, ?string $providerKey = null): SocialActivityLog
    {
        $payload = compact('event', 'message', 'context', 'level', 'userId', 'providerKey');
        $payload['user_id'] = $userId;
        $payload['provider_key'] = $providerKey;
        if ($loggable) {
            $payload['loggable_type'] = $loggable->getMorphClass();
            $payload['loggable_id'] = $loggable->getKey();
        }
        return SocialActivityLog::query()->create($payload);
    }
}
