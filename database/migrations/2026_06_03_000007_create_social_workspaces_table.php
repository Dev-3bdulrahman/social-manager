<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('social_workspaces', function(Blueprint $table){ $table->id(); $table->foreignId('owner_id')->nullable()->index(); $table->string('name'); $table->string('slug')->unique(); $table->string('plan')->default('starter'); $table->unsignedInteger('monthly_posts_limit')->default(100); $table->unsignedInteger('monthly_ai_credits')->default(1000); $table->json('settings')->nullable(); $table->timestamps(); }); Schema::create('social_workspace_users', function(Blueprint $table){ $table->id(); $table->foreignId('social_workspace_id')->constrained('social_workspaces')->cascadeOnDelete(); $table->foreignId('user_id')->index(); $table->string('role')->default('editor'); $table->json('permissions')->nullable(); $table->timestamps(); $table->unique(['social_workspace_id','user_id']); }); }
 public function down(): void { Schema::dropIfExists('social_workspace_users'); Schema::dropIfExists('social_workspaces'); }
};
