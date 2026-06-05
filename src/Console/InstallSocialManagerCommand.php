<?php

namespace Fanzly\SocialManager\Console;

use Fanzly\SocialManager\Core\ProviderRegistry;
use Fanzly\SocialManager\Models\SocialProvider;
use Illuminate\Console\Command;
use Fanzly\SocialManager\Models\SocialAiProvider;
use Fanzly\SocialManager\Models\SocialAiPrompt;

class InstallSocialManagerCommand extends Command
{
    protected $signature = 'social-manager:install';
    protected $description = 'Install and seed Fanzly Social Manager providers.';

    public function handle(ProviderRegistry $registry): int
    {
        foreach ($registry->all() as $provider) {
            SocialProvider::query()->updateOrCreate(
                ['key' => $provider->key()],
                [
                    'name' => $provider->name(),
                    'driver_class' => get_class($provider),
                    'features' => $provider->features(),
                    'config_schema' => $provider->configFields(),
                ]
            );
        }
        

        foreach ([
            ['key'=>'openai','name'=>'OpenAI','driver_class'=>\Fanzly\SocialManager\Services\AI\Providers\OpenAIProvider::class,'config_schema'=>['api_key'=>['label'=>'API Key','type'=>'password','encrypted'=>true], 'default_model'=>['label'=>'Default Model','type'=>'text','encrypted'=>false]],'models'=>['gpt-4.1','gpt-4.1-mini']],
            ['key'=>'claude','name'=>'Claude','driver_class'=>\Fanzly\SocialManager\Services\AI\Providers\ClaudeProvider::class,'config_schema'=>['api_key'=>['label'=>'API Key','type'=>'password','encrypted'=>true], 'default_model'=>['label'=>'Default Model','type'=>'text','encrypted'=>false]],'models'=>['claude-3-5-sonnet-latest','claude-3-5-haiku-latest']],
            ['key'=>'gemini','name'=>'Gemini','driver_class'=>\Fanzly\SocialManager\Services\AI\Providers\GeminiProvider::class,'config_schema'=>['api_key'=>['label'=>'API Key','type'=>'password','encrypted'=>true], 'default_model'=>['label'=>'Default Model','type'=>'text','encrypted'=>false]],'models'=>['gemini-1.5-pro','gemini-1.5-flash']],
        ] as $provider) {
            SocialAiProvider::updateOrCreate(['key'=>$provider['key']], $provider + ['is_enabled' => $provider['key'] === 'openai']);
        }

        SocialAiPrompt::updateOrCreate(['key'=>'weekly_content_plan'], [
            'name'=>'Weekly Content Plan', 'type'=>'planner', 'default_ai_provider'=>'openai', 'default_model'=>'gpt-4.1-mini', 'is_active'=>true,
            'system_prompt'=>'You are a senior social media strategist. Return valid JSON only.',
            'user_prompt_template'=>'Create a 7-day content plan for niche {{niche}} on {{platform}}. Use this brand voice: {{brand_voice}}. Use this knowledge: {{knowledge_base}}. Return JSON with posts: day, title, caption, hashtags, format, cta.'
        ]);

        $this->info('Fanzly Social Manager installed successfully.');
        return self::SUCCESS;
    }
}
