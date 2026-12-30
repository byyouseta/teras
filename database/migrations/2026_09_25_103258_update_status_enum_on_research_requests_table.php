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
        DB::statement("
            ALTER TABLE research_requests
            MODIFY COLUMN status ENUM(
                'submitted',
                'verification',
                'ethic_review',
                'revision',
                'approved',
                'payment',
                'active',
                'report_submitted',
                'report_verification',
                'research_completed',
                'final_report',
                'completed',
                'rejected',
                'cancelled'
            ) NOT NULL DEFAULT 'submitted'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE research_requests
            MODIFY COLUMN status ENUM(
                'submitted',
                'verification',
                'ethic_review',
                'revision',
                'approved',
                'payment',
                'active',
                'completed',
                'rejected',
                'cancelled'
            ) NOT NULL DEFAULT 'submitted'
        ");
    }
};
