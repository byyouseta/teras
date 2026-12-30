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
        Schema::create('research_registration_verifications', function (Blueprint $table) {
            $table->id();
            $table->uuid('registration_token')->unique();

            $table->string('name');
            $table->string('email');
            $table->string('phone', 30);

            $table->string('channel')->nullable(); // email / whatsapp

            $table->string('otp_hash')->nullable();
            $table->timestamp('otp_sent_at')->nullable();
            $table->timestamp('otp_expires_at')->nullable();

            $table->unsignedTinyInteger('otp_attempts')->default(0);

            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_registration_verifications');
    }
};
