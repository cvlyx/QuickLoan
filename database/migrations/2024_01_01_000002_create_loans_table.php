<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrower_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('lender_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('amount', 15, 2);
            $table->decimal('interest_rate', 5, 2)->default(8.5);
            $table->decimal('total_repayment', 15, 2);
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->string('purpose');
            $table->integer('repayment_period_months');
            $table->enum('status', ['pending', 'approved', 'active', 'completed', 'rejected', 'defaulted'])->default('pending');
            $table->date('applied_date');
            $table->date('approved_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('completed_date')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
