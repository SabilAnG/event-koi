<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('judges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('specialization')->nullable();
            $table->string('license_number')->nullable()->unique();
            $table->string('status', 32)->default('active');
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('judge_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('judge_id')->constrained('judges')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('event_category_id')->nullable()->constrained('event_categories')->cascadeOnDelete();
            $table->string('role', 32)->default('judge'); // head_judge, judge, observer
            $table->timestamps();

            $table->unique(['judge_id', 'event_id', 'event_category_id'], 'judge_assign_unique');
        });

        Schema::create('score_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->nullable()->constrained('events')->cascadeOnDelete();
            $table->string('name');         // body shape, color, pattern, ...
            $table->string('code')->nullable();
            $table->decimal('max_score', 6, 2)->default(100);
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('judge_id')->constrained('judges')->cascadeOnDelete();
            $table->foreignId('registration_item_id')->constrained('registration_items')->cascadeOnDelete();
            $table->foreignId('score_category_id')->constrained('score_categories')->cascadeOnDelete();
            $table->decimal('score', 6, 2);
            $table->text('notes')->nullable();
            $table->timestamp('scored_at')->useCurrent();
            $table->timestamps();

            $table->unique(['judge_id', 'registration_item_id', 'score_category_id'], 'score_unique');
            $table->index('registration_item_id');
        });

        Schema::create('score_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('score_id')->nullable()->constrained('scores')->nullOnDelete();
            $table->foreignId('judge_id')->constrained('judges')->cascadeOnDelete();
            $table->foreignId('registration_item_id')->constrained('registration_items')->cascadeOnDelete();
            $table->decimal('old_score', 6, 2)->nullable();
            $table->decimal('new_score', 6, 2);
            $table->string('action', 32); // create, update, reset
            $table->text('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('event_category_id')->nullable()->constrained('event_categories')->nullOnDelete();
            $table->foreignId('registration_item_id')->constrained('registration_items')->cascadeOnDelete();
            $table->decimal('total_score', 8, 2)->default(0);
            $table->unsignedInteger('rank')->nullable();
            $table->string('award')->nullable(); // Grand Champion, Best in Size, ...
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['event_id', 'event_category_id', 'rank']);
            $table->unique('registration_item_id', 'ranking_item_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rankings');
        Schema::dropIfExists('score_logs');
        Schema::dropIfExists('scores');
        Schema::dropIfExists('score_categories');
        Schema::dropIfExists('judge_assignments');
        Schema::dropIfExists('judges');
    }
};
