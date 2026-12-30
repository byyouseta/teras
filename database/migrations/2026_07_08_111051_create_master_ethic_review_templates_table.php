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
        Schema::create('master_ethic_review_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('master_ethic_review_templates')
                ->nullOnDelete();

            $table->string('number', 20); // 1, 2, 6, 6.a

            $table->string('title');

            $table->longText('description')->nullable();

            $table->integer('sort_order')->default(0);
            $table->boolean('has_assessment')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_ethic_review_templates');
    }
};
