<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HazardVerification extends Model
{
    protected $fillable = [
        'hazard_report_id',
        'user_id',
        'response',
        'reason',
    ];

    public function hazardReport(): BelongsTo
    {
        return $this->belongsTo(HazardReport::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}