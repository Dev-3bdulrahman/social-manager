<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('social_media_items', function(Blueprint $table){ $table->id(); $table->foreignId('user_id')->nullable()->index(); $table->foreignId('social_workspace_id')->nullable()->index(); $table->string('disk')->default('public'); $table->string('path'); $table->string('original_name')->nullable(); $table->string('mime_type')->nullable(); $table->unsignedBigInteger('size')->default(0); $table->unsignedInteger('width')->nullable(); $table->unsignedInteger('height')->nullable(); $table->unsignedInteger('duration')->nullable(); $table->string('type')->default('file'); $table->json('tags')->nullable(); $table->json('variants')->nullable(); $table->timestamps(); }); } public function down(): void { Schema::dropIfExists('social_media_items'); } };
