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
        Schema::create('research_ethic_letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_request_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('research_ethic_review_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            /*
    |--------------------------------------------------------------------------
    | Administrasi Surat
    |--------------------------------------------------------------------------
    */

            $table->string('letter_number')->nullable();

            $table->date('letter_date')->nullable();

            $table->date('valid_from')->nullable();

            $table->date('valid_until')->nullable();
            /*
    |--------------------------------------------------------------------------
    | Penandatangan
    |--------------------------------------------------------------------------
    */

            $table->string('signer_name')->nullable();

            $table->string('signer_position')->nullable();

            $table->string('signer_nip')->nullable();

            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_ethic_letters');
    }
};
