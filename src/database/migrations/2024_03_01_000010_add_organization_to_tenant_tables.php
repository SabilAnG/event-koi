<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['events', 'venues', 'leagues', 'judges', 'albums'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->foreignId('organization_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('organizations')
                    ->nullOnDelete();
                $t->index('organization_id');
            });
        }
    }

    public function down(): void
    {
        foreach (['events', 'venues', 'leagues', 'judges', 'albums'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropForeign([$table.'_organization_id_foreign']);
                $t->dropIndex([$table.'_organization_id_index']);
                $t->dropColumn('organization_id');
            });
        }
    }
};
