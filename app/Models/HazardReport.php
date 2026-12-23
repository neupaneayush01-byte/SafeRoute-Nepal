<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HazardReport extends Model
{
    protected $fillable = [
        'user_id',
        'category',
        'description',
        'latitude',
        'longitude',
        'status',
    ];

    /**
     * Get the user who submitted this hazard report.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
