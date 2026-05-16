<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bank_accounts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->string('bank_name', 80);           // BCA, BNI, Mandiri
            $t->string('account_number', 50);
            $t->string('account_holder', 120);
            $t->string('branch', 120)->nullable();
            $t->string('logo')->nullable();
            $t->text('instructions')->nullable();  // catatan tambahan
            $t->boolean('is_active')->default(true);
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->timestamps();

            $t->index(['is_active', 'sort_order']);
        });

        Schema::table('payments', function (Blueprint $t) {
            $t->foreignId('bank_account_id')->nullable()->after('payment_method_id')->constrained()->nullOnDelete();
            $t->string('proof_path')->nullable()->after('payload');
            $t->string('sender_name', 120)->nullable()->after('proof_path');
            $t->string('sender_bank', 80)->nullable()->after('sender_name');
            $t->string('sender_account', 80)->nullable()->after('sender_bank');
            $t->dateTime('transferred_at')->nullable()->after('sender_account');
            $t->text('user_notes')->nullable()->after('transferred_at');
            $t->text('admin_notes')->nullable()->after('user_notes');
            $t->foreignId('verified_by')->nullable()->after('admin_notes')->constrained('users')->nullOnDelete();
            $t->dateTime('verified_at')->nullable()->after('verified_by');
            $t->text('rejection_reason')->nullable()->after('verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $t) {
            $t->dropConstrainedForeignId('bank_account_id');
            $t->dropConstrainedForeignId('verified_by');
            $t->dropColumn([
                'proof_path', 'sender_name', 'sender_bank', 'sender_account',
                'transferred_at', 'user_notes', 'admin_notes',
                'verified_at', 'rejection_reason',
            ]);
        });
        Schema::dropIfExists('bank_accounts');
    }
};
