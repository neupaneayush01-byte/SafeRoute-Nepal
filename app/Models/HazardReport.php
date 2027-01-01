<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HazardReport extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category',
        'description',
        'location_name',
        'latitude',
        'longitude',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_reason',
        'reviewer_latitude',
        'reviewer_longitude',
        'reviewer_distance_km',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'reviewer_latitude' => 'float',
            'reviewer_longitude' => 'float',
            'reviewer_distance_km' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function media(): HasMany
    {
        return $this->hasMany(HazardReportMedia::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(HazardVerification::class);
    }
}
