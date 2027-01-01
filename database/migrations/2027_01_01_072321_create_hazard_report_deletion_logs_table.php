<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hazard_report_deletion_logs', function (Blueprint $table) {
            $table->id();

            // Kept without a foreign key so the audit survives
            // even if the original report is permanently deleted.
            $table->unsignedBigInteger('hazard_report_id')->nullable()->index();

            // The deleting user's ID may become null if their account is deleted.
            $table->foreignId('deleted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Preserve the name for historical accountability.
            $table->string('deleted_by_name');

            // Mandatory explanation for the deletion.
            $table->text('reason');

            // Preserve the original report details for audit purposes.
            $table->json('report_snapshot');

            $table->timestamp('deleted_at')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hazard_report_deletion_logs');
    }
};
