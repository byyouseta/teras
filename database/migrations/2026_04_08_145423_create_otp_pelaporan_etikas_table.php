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
        Schema::create('otp_pelaporan_etikas', function (Blueprint $table) {
            $table->id();
            $table->string('no_tiket'); // relasi ke laporan
            $table->string('contact'); // email / no hp

            $table->string('otp_hash'); // OTP dalam bentuk hash

            $table->timestamp('expired_at');
            $table->integer('attempts')->default(0);

            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_pelaporan_etikas');
    }
};
