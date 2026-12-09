<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EnvironmentalReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_ticket',
        'reporter_id',
        'eco_zone_id',
        'incident_category',
        'severity',
        'description',
        'estimated_waste_kg',
        'before_photo_path',
        'status',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function ecoZone(): BelongsTo
    {
        return $this->belongsTo(EcoZone::class, 'eco_zone_id');
    }

    public function cleanupTask(): HasOne
    {
        return $this->hasOne(CleanupTask::class, 'report_id');
    }
}