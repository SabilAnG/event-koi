<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contestants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('breed')->nullable();        // kohaku, sanke, showa, ...
            $table->string('variety')->nullable();      // doitsu, gin rin, ...
            $table->string('bloodline')->nullable();
            $table->string('gender', 16)->nullable();   // male/female/unknown
            $table->unsignedSmallInteger('size_cm')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('photo')->nullable();
            $table->text('description')->nullable();
            $table->string('owner_certificate')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'name']);
        });

        Schema::create('contestant_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contestant_id')->constrained('contestants')->cascadeOnDelete();
            $table->string('path');
            $table->string('caption')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contestant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contestant_id')->constrained('contestants')->cascadeOnDelete();
            $table->string('type', 64); // certificate, health, pedigree
            $table->string('path');
            $table->string('label')->nullable();
            $table->timestamps();
        });

        Schema::create('contestant_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('size_range')->nullable();
            $table->string('breed_filter')->nullable();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contestant_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contestant_id')->constrained('contestants')->cascadeOnDelete();
            $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->unsignedInteger('rank')->nullable();
            $table->string('award')->nullable();
            $table->decimal('total_score', 8, 2)->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contestant_histories');
        Schema::dropIfExists('contestant_classes');
        Schema::dropIfExists('contestant_documents');
        Schema::dropIfExists('contestant_photos');
        Schema::dropIfExists('contestants');
    }
};
