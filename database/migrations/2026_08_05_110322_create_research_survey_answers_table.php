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
        Schema::create('research_survey_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_survey_question_id')
                ->constrained('research_survey_questions')
                ->cascadeOnDelete();

            $table->foreignId('research_survey_option_id')
                ->nullable()
                ->constrained('research_survey_options')
                ->nullOnDelete();

            $table->longText('answer_text')->nullable();
            $table->integer('score')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_survey_answers');
    }
};
