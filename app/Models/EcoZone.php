<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EcoZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'zone_code',
        'district',
        'location_name',
        'facility_type',
        'green_area_m2',
        'condition_status',
    ];

    public function reports(): HasMany
    {
        return $this->hasMany(EnvironmentalReport::class, 'eco_zone_id');
    }
}