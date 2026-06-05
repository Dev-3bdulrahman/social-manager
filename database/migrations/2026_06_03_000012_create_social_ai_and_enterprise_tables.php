<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('social_ai_providers', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('driver_class')->nullable();
            $table->json('config_schema')->nullable();
            $table->json('models')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();
        });

        Schema::create('social_ai_provider_settings', function (Blueprint $table) {
            $table->id();
            $table->string('provider_key');
            $table->string('key');
            $table->longText('value')->nullable();
            $table->boolean('is_encrypted')->default(true);
            $table->timestamps();
            $table->unique(['provider_key', 'key']);
        });

        Schema::create('social_ai_prompts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->index();
            $table->string('key')->index();
            $table->string('name');
            $table->string('type')->default('caption');
            $table->longText('system_prompt')->nullable();
            $table->longText('user_prompt_template');
            $table->json('schema')->nullable();
            $table->string('default_ai_provider')->nullable();
            $table->string('default_model')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('social_brand_voices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->index();
            $table->string('name');
            $table->string('tone')->nullable();
            $table->string('language')->default('ar');
            $table->longText('description')->nullable();
            $table->json('dos')->nullable();
            $table->json('donts')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('social_knowledge_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->index();
            $table->string('title');
            $table->string('type')->default('text');
            $table->string('source_url')->nullable();
            $table->string('file_path')->nullable();
            $table->longText('content')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('social_competitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->index();
            $table->string('name');
            $table->string('provider_key')->nullable()->index();
            $table->string('profile_url');
            $table->string('provider_account_id')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('social_competitor_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competitor_id')->index();
            $table->json('top_posts')->nullable();
            $table->json('metrics')->nullable();
            $table->json('hashtags')->nullable();
            $table->json('raw')->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->timestamps();
        });

        Schema::create('social_trend_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->index();
            $table->string('country')->nullable();
            $table->string('niche')->nullable();
            $table->string('provider_key')->nullable();
            $table->json('keywords')->nullable();
            $table->json('data')->nullable();
            $table->json('recommendations')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('social_workflows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->index();
            $table->string('name');
            $table->string('trigger_event');
            $table->json('conditions')->nullable();
            $table->json('actions')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });

        Schema::create('social_plugins', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('version')->default('1.0.0');
            $table->string('service_provider')->nullable();
            $table->json('manifest')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();
        });

        Schema::create('social_security_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->index();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('event');
            $table->string('ip')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('social_api_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->index();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('name');
            $table->string('prefix', 16)->index();
            $table->string('token_hash');
            $table->json('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['social_api_keys','social_security_events','social_plugins','social_workflows','social_trend_reports','social_competitor_snapshots','social_competitors','social_knowledge_documents','social_brand_voices','social_ai_prompts','social_ai_provider_settings','social_ai_providers'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
