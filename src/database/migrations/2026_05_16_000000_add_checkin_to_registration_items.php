<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('registration_items', function (Blueprint $table) {
            $table->timestamp('checked_in_at')->nullable()->after('status');
            $table->string('checked_in_by', 100)->nullable()->after('checked_in_at');
            $table->index('checked_in_at');
        });
    }

    public function down(): void
    {
        Schema::table('registration_items', function (Blueprint $table) {
            $table->dropIndex(['checked_in_at']);
            $table->dropColumn(['checked_in_at', 'checked_in_by']);
        });
    }
};
