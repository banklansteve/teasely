<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_personality_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('key', 80);
            $table->text('value')->nullable();
            $table->string('tier', 24)->default('core')->index();
            $table->timestamps();

            $table->unique(['user_id', 'key']);
        });

        Schema::table('matches', function (Blueprint $table) {
            $table->string('discovery_stage', 32)->default('intro')->after('status');
            $table->json('discovery_progress')->nullable()->after('discovery_stage');
            $table->timestamp('discovery_unlocked_at')->nullable()->after('discovery_progress');
        });

        Schema::create('daily_match_deck_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('deck_date');
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'deck_date', 'match_id']);
            $table->index(['user_id', 'deck_date']);
        });

        // Legacy rows already messaged under old rules — keep messaging working.
        DB::table('matches')->update([
            'discovery_unlocked_at' => now(),
            'discovery_stage' => 'unlocked',
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_match_deck_items');

        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn(['discovery_stage', 'discovery_progress', 'discovery_unlocked_at']);
        });

        Schema::dropIfExists('user_personality_answers');
    }
};
