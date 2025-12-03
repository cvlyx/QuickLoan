<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lender_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('minimum_loan_amount', 15, 2)->default(175000);
            $table->decimal('maximum_loan_amount', 15, 2)->default(8750000);
            $table->decimal('default_interest_rate', 5, 2)->default(8.5);
            $table->integer('minimum_trust_score')->default(50);
            $table->decimal('total_lent', 15, 2)->default(0);
            $table->decimal('total_earned', 15, 2)->default(0);
            $table->integer('active_loans')->default(0);
            $table->integer('completed_loans')->default(0);
            $table->integer('total_loans_given')->default(0);
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->integer('total_reviews')->default(0);
            $table->boolean('is_active')->default(true);
            $table->text('bio')->nullable();
            $table->json('preferred_loan_purposes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lender_profiles');
    }
};
