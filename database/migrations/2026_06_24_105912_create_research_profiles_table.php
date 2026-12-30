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
        Schema::create('research_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_request_id')
                ->constrained()
                ->cascadeOnDelete();

            // Data klinis
            $table->string('nim')->nullable();
            $table->string('study_program')->nullable();
            $table->string('faculty')->nullable();
            $table->string('university')->nullable();

            // Cadangan kebutuhan berikutnya
            $table->string('supervisor_name')->nullable();
            $table->string('second_supervisor_name')->nullable();
            $table->string('institution_unit')->nullable();
            $table->string('position')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_profiles');
    }
};
