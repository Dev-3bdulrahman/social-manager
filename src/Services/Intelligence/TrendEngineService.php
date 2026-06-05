<?php

namespace Fanzly\SocialManager\Services\Intelligence;

use Fanzly\SocialManager\Models\SocialTrendReport;

class TrendEngineService
{
    public function createReport(array $input): SocialTrendReport
    {
        $keywords = collect($input['keywords'] ?? [])->filter()->values()->all();
        $recommendations = collect($keywords)->map(fn ($k) => [
            'keyword' => $k,
            'angle' => 'حوّل هذا الترند إلى محتوى تعليمي/بيعي مرتبط بالبراند.',
            'formats' => ['reel', 'carousel', 'short'],
        ])->values()->all();

        return SocialTrendReport::create([
            'workspace_id' => $input['workspace_id'] ?? null,
            'country' => $input['country'] ?? null,
            'niche' => $input['niche'] ?? null,
            'provider_key' => $input['provider_key'] ?? null,
            'keywords' => $keywords,
            'data' => $input['data'] ?? [],
            'recommendations' => $recommendations,
            'generated_at' => now(),
        ]);
    }
}
