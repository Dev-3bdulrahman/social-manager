<?php

namespace Fanzly\SocialManager\Services\AI;

class ContentScoringService
{
    public function score(array $post): array
    {
        $caption = (string)($post['caption'] ?? '');
        $hashtags = $post['hashtags'] ?? [];
        $score = 50;
        if (mb_strlen($caption) >= 80) $score += 10;
        if (str_contains($caption, '?')) $score += 10;
        if (preg_match('/(احجز|اطلب|تواصل|اشترك|learn|book|contact)/iu', $caption)) $score += 10;
        if (is_array($hashtags) && count($hashtags) >= 3) $score += 10;
        return ['score' => min(100, $score), 'notes' => ['hook'=>mb_strlen($caption) >= 80, 'cta'=>preg_match('/(احجز|اطلب|تواصل|اشترك|learn|book|contact)/iu', $caption) === 1]];
    }
}
