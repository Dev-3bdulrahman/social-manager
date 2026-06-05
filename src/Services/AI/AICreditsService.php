<?php
namespace Fanzly\SocialManager\Services\AI;
use Fanzly\SocialManager\Models\SocialAiUsage;
use Fanzly\SocialManager\Models\SocialWorkspace;
use RuntimeException;
class AICreditsService { public function ensureAvailable(?int $userId, ?int $workspaceId, int $credits): void { if(!$workspaceId) return; $workspace=SocialWorkspace::query()->find($workspaceId); if(!$workspace) return; $used=SocialAiUsage::query()->where('social_workspace_id',$workspaceId)->whereMonth('created_at',now()->month)->whereYear('created_at',now()->year)->sum('credits'); if(($used+$credits)>$workspace->monthly_ai_credits) throw new RuntimeException('AI credit limit exceeded for this workspace.'); } public function record(?int $userId, ?int $workspaceId, string $feature, int $credits=1, array $metadata=[]): SocialAiUsage { return SocialAiUsage::query()->create(['user_id'=>$userId,'social_workspace_id'=>$workspaceId,'provider'=>$metadata['provider']??'openai','feature'=>$feature,'credits'=>$credits,'prompt_tokens'=>(int)($metadata['prompt_tokens']??0),'completion_tokens'=>(int)($metadata['completion_tokens']??0),'metadata'=>$metadata]); } }
