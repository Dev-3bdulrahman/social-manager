<?php

namespace Fanzly\SocialManager\Providers\OpenAI;

use Fanzly\SocialManager\Providers\AbstractProvider;

class OpenAIProvider extends AbstractProvider
{
    public function key(): string { return 'openai'; }
    public function name(): string { return 'OpenAI'; }
    public function features(): array { return ['ai_content_planner','ai_caption_generator','structured_outputs']; }

    public function configFields(): array
    {
        return [
            'api_key' => ['label' => 'OpenAI API Key', 'type' => 'password', 'encrypted' => true, 'required' => true],
            'model' => ['label' => 'Model', 'type' => 'text', 'encrypted' => false, 'required' => false],
        ];
    }
}
