<?php

namespace Database\Seeders;

use App\Models\EcoZone;
use App\Models\EnvironmentalReport;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnvironmentalReportSeeder extends Seeder
{
    public function run(): void
    {
        $warga = User::where('email', 'warga@ecopulse.id')->first();
        $zone1 = EcoZone::where('zone_code', 'ZN-MJR-01')->first();
        $zone2 = EcoZone::where('zone_code', 'ZN-MJR-02')->first();
        $zone3 = EcoZone::where('zone_code', 'ZN-KTA-01')->first();

        if (!$warga || !$zone1 || !$zone2 || !$zone3) {
            return;
        }

        EnvironmentalReport::updateOrCreate(
            ['report_ticket' => 'ECO-20261201-0001'],
            [
                'reporter_id' => $warga->id,
                'eco_zone_id' => $zone2->id,
                'incident_category' => 'sampah_liar',
                'severity' => 'high',
                'description' => 'Tumpukan limbah plastik rumah tangga meluber ke bahu jalan akses TPS3R.',
                'estimated_waste_kg' => 140.00,
                'status' => 'resolved',
            ]
        );

        EnvironmentalReport::updateOrCreate(
            ['report_ticket' => 'ECO-20261205-0002'],
            [
                'reporter_id' => $warga->id,
                'eco_zone_id' => $zone3->id,
                'incident_category' => 'kerusakan_rth',
                'severity' => 'high',
                'description' => 'Ranting pohon tumbang menutup jalur jogging track dan merusak tanaman perdu.',
                'estimated_waste_kg' => 85.00,
                'status' => 'assigned',
            ]
        );

        EnvironmentalReport::updateOrCreate(
            ['report_ticket' => 'ECO-20261208-0003'],
            [
                'reporter_id' => $warga->id,
                'eco_zone_id' => $zone1->id,
                'incident_category' => 'drainase_tersumbat',
                'severity' => 'critical',
                'description' => 'Saluran air sisi timur taman tersumbat sedimen dan sampah sehingga meluap saat hujan.',
                'estimated_waste_kg' => 210.00,
                'status' => 'pending',
            ]
        );
    }
}