<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('media_type', 20)->index(); // image, video
            $table->string('provider', 40)->default('cloudinary')->index();
            $table->string('provider_public_id', 255);
            $table->string('secure_url');
            $table->string('thumbnail_url')->nullable();
            $table->unsignedInteger('bytes')->nullable();
            $table->unsignedSmallInteger('duration_seconds')->nullable();
            $table->unsignedSmallInteger('position')->default(0)->index();
            $table->boolean('is_primary')->default(false)->index();
            $table->boolean('is_approved')->default(true)->index();
            $table->timestamps();

            $table->unique(['user_id', 'provider_public_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_media');
    }
};
