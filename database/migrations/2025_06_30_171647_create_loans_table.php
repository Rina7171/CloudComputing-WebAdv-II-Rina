<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_request_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('borrower_profile_id')->constrained()->onDelete('cascade');
            $table->foreignId('lender_profile_id')->constrained()->onDelete('cascade');
            $table->foreignId('loanpackage_id')->nullable()->constrained('loan_packages')->nullOnDelete();
            $table->string('loan_name');
            $table->decimal('amount', 15, 2);
            $table->decimal('interest_rate', 5, 2);
            $table->integer('duration'); // in months
            $table->string('payment_frequency')->default('monthly');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('active'); // active, completed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
