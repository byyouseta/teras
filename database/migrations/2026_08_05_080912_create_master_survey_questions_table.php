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
        Schema::create('master_survey_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('order_no');
            $table->text('question');
            $table->enum('type', ['option', 'textarea'])->default('option');
            $table->boolean('required')->default(true);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_survey_questions');
    }
};
