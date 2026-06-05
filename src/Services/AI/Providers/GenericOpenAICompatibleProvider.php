<?php

namespace Fanzly\SocialManager\Services\AI\Providers;

class GenericOpenAICompatibleProvider extends OpenAIProvider
{
    public function key(): string { return 'openai_compatible'; }
}
