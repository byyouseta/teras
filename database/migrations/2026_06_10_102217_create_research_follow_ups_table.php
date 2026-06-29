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
    | History yang menyebabkan follow up ini dibuat
    |--------------------------------------------------------------------------
    */
            $table->foreignId('research_status_history_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /*
    |--------------------------------------------------------------------------
    | Jenis follow up
    |--------------------------------------------------------------------------
    */
            $table->string('type');

            /*
    |--------------------------------------------------------------------------
    | Status tiket
    |--------------------------------------------------------------------------
    */
            $table->enum('status', [
                'open',
                'closed'
            ])->default('open');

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
