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
        Schema::create('master_survey_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_survey_question_id')
                ->constrained('master_survey_questions')
                ->cascadeOnDelete();

            $table->unsignedInteger('order_no');
            $table->string('answer', 150);
            $table->integer('score');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_survey_question_options');
    }
};
