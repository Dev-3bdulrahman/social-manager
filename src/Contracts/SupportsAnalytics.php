<?php

namespace Fanzly\SocialManager\Contracts;

use Fanzly\SocialManager\Models\SocialPost;

interface SupportsAnalytics
{
    public function metrics(string $providerPostId, ?SocialPost $post = null): array;
}
