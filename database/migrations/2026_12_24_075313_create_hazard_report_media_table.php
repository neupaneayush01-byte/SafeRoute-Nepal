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
        Schema::create('hazard_report_media', function (Blueprint $table) {
            $table->id();

            // Hazard report associated with this media file
            $table->foreignId('hazard_report_id')
                ->constrained('hazard_reports')
                ->cascadeOnDelete();

            // Stored file information
            $table->string('file_path');
            $table->string('original_filename');
            $table->string('mime_type');
            $table->unsignedBigInteger('file_size');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hazard_report_media');
    }
};
