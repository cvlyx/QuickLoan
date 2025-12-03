<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['borrower', 'lender', 'admin'])->default('borrower')->after('email');
            $table->string('phone')->nullable()->after('email');
            $table->string('id_number')->nullable()->after('phone');
            $table->string('id_type')->nullable()->after('id_number');
            $table->string('id_document_path')->nullable()->after('id_type');
            $table->string('selfie_path')->nullable()->after('id_document_path');
            $table->boolean('is_verified')->default(false)->after('selfie_path');
            $table->timestamp('verified_at')->nullable()->after('is_verified');
            $table->decimal('balance', 15, 2)->default(0)->after('verified_at');
            $table->decimal('lender_balance', 15, 2)->default(0)->after('balance');
            $table->integer('trust_score')->default(50)->after('lender_balance');
            $table->integer('total_loans')->default(0)->after('trust_score');
            $table->integer('successful_repayments')->default(0)->after('total_loans');
            $table->text('address')->nullable()->after('successful_repayments');
            $table->date('date_of_birth')->nullable()->after('address');
            $table->string('profile_photo')->nullable()->after('date_of_birth');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'phone', 'id_number', 'id_type', 'id_document_path',
                'selfie_path', 'is_verified', 'verified_at', 'balance',
                'lender_balance', 'trust_score', 'total_loans',
                'successful_repayments', 'address', 'date_of_birth', 'profile_photo'
            ]);
        });
    }
};
