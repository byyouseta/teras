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
        Schema::create('research_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_request_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Modul asal follow up
            |--------------------------------------------------------------------------
            */
            $table->string('module', 30);

            /*
            |--------------------------------------------------------------------------
            | ID data modul
            |--------------------------------------------------------------------------
            */
            $table->unsignedBigInteger('module_id');

            /*
            |--------------------------------------------------------------------------
            | Status follow up
            |--------------------------------------------------------------------------
            */
            $table->string('status', 30)
                ->default('open');
            /*
                |--------------------------------------------------------------------------
                | Waktu
                |--------------------------------------------------------------------------
                */
            $table->timestamp('closed_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Pembuat follow up
            |--------------------------------------------------------------------------
            */
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->index(['module', 'module_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_follow_ups');
    }
};
