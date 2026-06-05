<?php

namespace Fanzly\SocialManager\Contracts;

use Fanzly\SocialManager\DTOs\PublishResultData;
use Fanzly\SocialManager\DTOs\SocialPostData;

interface SupportsPublishing
{
    public function publish(SocialPostData $post): PublishResultData;
}
