<?php

namespace Fanzly\SocialManager\Services\Workflows;

use Fanzly\SocialManager\Models\SocialWorkflow;
use Illuminate\Support\Facades\Http;

class WorkflowRunner
{
    public function dispatch(string $event, array $payload = []): void
    {
        SocialWorkflow::query()->where('trigger_event', $event)->where('is_enabled', true)->each(function (SocialWorkflow $workflow) use ($payload) {
            foreach (($workflow->actions ?? []) as $action) {
                if (($action['type'] ?? null) === 'webhook' && filled($action['url'] ?? null)) {
                    Http::timeout(10)->post($action['url'], ['event' => $workflow->trigger_event, 'payload' => $payload]);
                }
                if (($action['type'] ?? null) === 'log') {
                    logger()->info('Fanzly social workflow action', ['workflow' => $workflow->id, 'payload' => $payload]);
                }
            }
        });
    }
}
