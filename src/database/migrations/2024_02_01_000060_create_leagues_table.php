<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leagues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('scope', 32)->default('national'); // national, regional, club
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('league_seasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('league_id')->constrained('leagues')->cascadeOnDelete();
            $table->string('name');
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->string('status', 32)->default('open'); // open, closed
            $table->timestamps();
        });

        Schema::create('league_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('league_season_id')->constrained('league_seasons')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->timestamps();

            $table->unique(['league_season_id', 'event_id'], 'league_event_unique');
        });

        Schema::create('league_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('league_season_id')->constrained('league_seasons')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('contestant_id')->constrained('contestants')->cascadeOnDelete();
            $table->foreignId('registration_item_id')->nullable()->constrained('registration_items')->nullOnDelete();
            $table->decimal('points', 8, 2)->default(0);
            $table->unsignedInteger('rank')->nullable();
            $table->string('award')->nullable();
            $table->timestamps();

            $table->index(['league_season_id', 'contestant_id']);
        });

        Schema::create('league_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('league_season_id')->constrained('league_seasons')->cascadeOnDelete();
            $table->foreignId('contestant_id')->constrained('contestants')->cascadeOnDelete();
            $table->decimal('total_points', 10, 2)->default(0);
            $table->unsignedInteger('rank')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['league_season_id', 'contestant_id'], 'league_ranking_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('league_rankings');
        Schema::dropIfExists('league_points');
        Schema::dropIfExists('league_events');
        Schema::dropIfExists('league_seasons');
        Schema::dropIfExists('leagues');
    }
};
