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
        Schema::create('research_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_request_id')->constrained()->cascadeOnDelete();
            $table->string('payment_code')->unique();
            $table->string('payment_method')->nullable();
            $table->string('payment_reference')->nullable();
            $table->string('provider')->nullable();
            $table->json('provider_response')->nullable();

            $table->decimal('amount', 15, 2);
            $table->timestamp('due_date');

            $table->string('letter_path')->nullable();
            $table->string('receipt_path')->nullable();

            $table->text('notes')->nullable();
            $table->string('status')->default('unpaid');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('receipt_uploaded_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_payments');
    }
};
