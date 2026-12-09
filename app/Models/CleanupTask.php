<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CleanupTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'officer_id',
        'assigned_by',
        'sla_deadline',
        'allocated_budget',
        'equipment_notes',
        'task_status',
    ];

    protected function casts(): array
    {
        return [
            'sla_deadline' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(EnvironmentalReport::class, 'report_id');
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function restorationLog(): HasOne
    {
        return $this->hasOne(RestorationLog::class, 'task_id');
    }
}