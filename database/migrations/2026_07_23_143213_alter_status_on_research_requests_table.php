<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE research_requests
            MODIFY status ENUM(
                'submitted',
                'verification',
                'ethic_review',
                'revision',
                'approved',
                'payment',
                'active',
                'final_report',
                'completed',
                'rejected',
                'cancelled'
            ) NOT NULL DEFAULT 'submitted'
        ");
        // tambah kolom completed_at
        DB::statement('ALTER TABLE research_requests ADD COLUMN completed_at TIMESTAMP NULL AFTER approved_at');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE research_requests
            MODIFY status ENUM(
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
            ) NOT NULL DEFAULT 'submitted'
        ");
        // hapus kolom completed_at
        DB::statement('ALTER TABLE research_requests DROP COLUMN completed_at');
    }
};
