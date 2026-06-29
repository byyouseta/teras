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
        Schema::create('research_review_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_review_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('description');
            $table->integer('sort_order');

            $table->text('value')->nullable();
            $table->longText('notes')->nullable();

            $table->enum('status', [
                'yes',
                'no',
            ]);

            $table->foreignId('reviewer_id')->constrained('users');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_review_items');
    }
};
