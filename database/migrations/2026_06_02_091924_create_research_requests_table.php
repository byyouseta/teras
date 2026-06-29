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
        Schema::create('research_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_no')->unique();

            $table->string('tracking_token', 64)->unique();

            $table->string('researcher_name');
            $table->string('identity_number', 30);
            $table->string('institution')->nullable();
            $table->string('email');
            $table->string('phone', 30);
            $table->text('address');

            $table->string('title');
            $table->longText('background');
            /*
            |--------------------------------------------------------------------------
            | Status Peneliti
            |--------------------------------------------------------------------------
            */
            $table->string('researcher_status');
            /*
            |--------------------------------------------------------------------------
            | Kategori Penelitian
            |--------------------------------------------------------------------------
            */
            $table->string('research_category');
            $table->string('research_type'); //metodologi, jenis penelitian, dll
            $table->string('research_design')->nullable();
            $table->text('research_location')->nullable();
            $table->text('research_variable')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Subject Penelitian
            |--------------------------------------------------------------------------
            */
            $table->string('research_subject');

            /*
            |--------------------------------------------------------------------------
            | Informasi Tambahan
            |--------------------------------------------------------------------------
            */
            $table->date('start_date');
            $table->date('end_date');
            $table->string('funding_source')->nullable();
            $table->integer('sample_size')->nullable();
            $table->boolean('need_medical_record')
                ->default(false);
            /*
            |--------------------------------------------------------------------------
            | Workflow
            |--------------------------------------------------------------------------
            */
            $table->enum('status', [
                'submitted',
                'verification',
                'ethic_review',
                'revision',
                'approved',
                'payment',
                'active',
                'finished',
                'rejected',
                'cancelled'
            ])->default('submitted');

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->index('request_no');
            $table->index('tracking_token');
            $table->index('email');
            $table->index('identity_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_requests');
    }
};
