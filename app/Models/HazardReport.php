<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    /**
     * Get all media files associated with this hazard report.
     */
    public function media(): HasMany
    {
        return $this->hasMany(HazardReportMedia::class);
    }
}
