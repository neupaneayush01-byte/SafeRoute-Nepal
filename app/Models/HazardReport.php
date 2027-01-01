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
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
