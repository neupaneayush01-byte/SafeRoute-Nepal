<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hazard_verifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hazard_report_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('response', 20);

            $table->text('reason')->nullable();

            $table->timestamps();

            // One current response per user for each hazard.
            $table->unique(
                ['hazard_report_id', 'user_id'],
                'hazard_verifications_report_user_unique'
            );

            $table->index('response');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hazard_verifications');
    }
};