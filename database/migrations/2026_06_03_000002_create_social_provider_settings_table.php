<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('social_provider_settings', function (Blueprint $table) {
            $table->id();
            $table->string('provider_key')->index();
            $table->string('environment')->default('production');
            $table->string('key');
            $table->longText('value')->nullable();
            $table->boolean('is_encrypted')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['provider_key', 'environment', 'key'], 'social_provider_settings_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_provider_settings');
    }
};
