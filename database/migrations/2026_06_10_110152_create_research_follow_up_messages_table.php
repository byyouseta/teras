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
        Schema::create('research_follow_up_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_follow_up_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
    |--------------------------------------------------------------------------
    | Pengirim pesan
    |--------------------------------------------------------------------------
    */
            $table->enum('sender', [
                'admin',
                'researcher'
            ]);

            /*
    |--------------------------------------------------------------------------
    | User internal
    |--------------------------------------------------------------------------
    */
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /*
    |--------------------------------------------------------------------------
    | Isi pesan
    |--------------------------------------------------------------------------
    */
            $table->longText('message');

            /*
    |--------------------------------------------------------------------------
    | Status dibaca
    |--------------------------------------------------------------------------
    */
            $table->timestamp('read_at')
                ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_follow_up_messages');
    }
};
