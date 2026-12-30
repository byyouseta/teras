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
        Schema::create('research_survey_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_survey_id')
                ->constrained('research_surveys')
                ->cascadeOnDelete();

            $table->unsignedInteger('order_no');

            $table->text('question');

            $table->enum('type', [
                'option',
                'textarea',
            ]);
            $table->boolean('required')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_survey_questions');
    }
};
