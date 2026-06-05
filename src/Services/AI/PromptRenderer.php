<?php

namespace Fanzly\SocialManager\Services\AI;

use Fanzly\SocialManager\Models\SocialAiPrompt;
use Fanzly\SocialManager\Models\SocialBrandVoice;
use Fanzly\SocialManager\Models\SocialKnowledgeDocument;

class PromptRenderer
{
    public function render(string $key, array $context = [], ?int $workspaceId = null): array
    {
        $prompt = SocialAiPrompt::query()->where('key', $key)->where('is_active', true)
            ->where(function ($q) use ($workspaceId) { $q->whereNull('workspace_id')->orWhere('workspace_id', $workspaceId); })
            ->latest('workspace_id')->firstOrFail();

        $brand = SocialBrandVoice::query()->where('workspace_id', $workspaceId)->where('is_default', true)->first();
        $knowledge = SocialKnowledgeDocument::query()->where('workspace_id', $workspaceId)->where('is_active', true)->limit(5)->pluck('content','title')->all();

        $vars = $context + ['brand_voice' => $brand?->toArray(), 'knowledge_base' => $knowledge];
        $template = $prompt->user_prompt_template;
        foreach ($vars as $k => $v) {
            $template = str_replace('{{'.$k.'}}', is_scalar($v) ? (string)$v : json_encode($v, JSON_UNESCAPED_UNICODE), $template);
        }
        return [
            'system' => $prompt->system_prompt ?: 'You are an expert social media strategist. Return valid JSON only.',
            'prompt' => $template,
            'model' => $prompt->default_model,
            'provider' => $prompt->default_ai_provider,
            'schema' => $prompt->schema,
        ];
    }
}
