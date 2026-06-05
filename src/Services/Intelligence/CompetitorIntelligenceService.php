<?php

namespace Fanzly\SocialManager\Services\Intelligence;

use Fanzly\SocialManager\Models\SocialCompetitor;
use Fanzly\SocialManager\Models\SocialCompetitorSnapshot;

class CompetitorIntelligenceService
{
    public function snapshot(SocialCompetitor $competitor, array $data = []): SocialCompetitorSnapshot
    {
        $snapshot = SocialCompetitorSnapshot::create([
            'competitor_id' => $competitor->id,
            'top_posts' => $data['top_posts'] ?? [],
            'metrics' => $data['metrics'] ?? [],
            'hashtags' => $data['hashtags'] ?? [],
            'raw' => $data,
            'captured_at' => now(),
        ]);
        $competitor->forceFill(['last_synced_at' => now()])->save();
        return $snapshot;
    }
}
