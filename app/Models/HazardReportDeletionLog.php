<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HazardReportDeletionLog extends Model
{
    protected $fillable = [
        'hazard_report_id',
        'deleted_by',
        'deleted_by_name',
        'reason',
        'report_snapshot',
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'report_snapshot' => 'array',
            'deleted_at' => 'datetime',
        ];
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
