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
        Schema::table('research_requests', function (Blueprint $table) {
            $table->string('research_design_other')->nullable()->after('research_design');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('research_requests', function (Blueprint $table) {
            $table->dropColumn('research_design_other');
        });
    }
};
