<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestorationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'verified_by',
        'completed_at',
        'actual_waste_collected_kg',
        'restored_area_m2',
        'actual_cost',
        'is_sla_met',
        'after_photo_path',
        'verification_notes',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'is_sla_met' => 'boolean',
        ];
    }

    public function cleanupTask(): BelongsTo
    {
        return $this->belongsTo(CleanupTask::class, 'task_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}