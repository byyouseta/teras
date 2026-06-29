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
        Schema::create('research_document_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_document_id');
            $table->integer('version');
            $table->string('original_name');
            $table->string('path');
            $table->string('mime_type')->nullable();
            $table->foreignId('research_message_attachment_id')->nullable();
            $table->foreignId('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_document_versions');
    }
};
