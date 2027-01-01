<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hazard_reports', function (Blueprint $table) {
            $table->foreignId('reviewed_by')
                ->nullable()
                ->after('status')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            $table->text('review_reason')->nullable()->after('reviewed_at');
            $table->decimal('reviewer_latitude', 10, 7)->nullable()->after('review_reason');
            $table->decimal('reviewer_longitude', 10, 7)->nullable()->after('reviewer_latitude');
            $table->decimal('reviewer_distance_km', 8, 3)->nullable()->after('reviewer_longitude');

            $table->index(['status', 'reviewed_at']);
        });
    }

    public function down(): void
    {
        Schema::table('hazard_reports', function (Blueprint $table) {
            $table->dropIndex(['status', 'reviewed_at']);
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn([
                'reviewed_at',
                'review_reason',
                'reviewer_latitude',
                'reviewer_longitude',
                'reviewer_distance_km',
            ]);
        });
    }
};
