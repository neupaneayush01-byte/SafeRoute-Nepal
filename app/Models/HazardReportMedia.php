<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HazardReportMedia extends Model
{
    protected $table = 'hazard_report_media';

    protected $fillable = [
        'hazard_report_id',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
    ];

    /**
     * Get the hazard report associated with this media file.
     */
    public function hazardReport(): BelongsTo
    {
        return $this->belongsTo(HazardReport::class);
    }
}
