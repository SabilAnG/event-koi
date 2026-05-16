<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key', 80)->unique();
            $t->text('value')->nullable();
            $t->string('group', 50)->default('general');
            $t->string('type', 20)->default('string'); // string|number|boolean|json|text
            $t->string('label', 160)->nullable();
            $t->text('description')->nullable();
            $t->timestamps();

            $t->index('group');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
