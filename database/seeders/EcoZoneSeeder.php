<?php

namespace Database\Seeders;

use App\Models\EcoZone;
use Illuminate\Database\Seeder;

class EcoZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            [
                'zone_code' => 'ZN-MJR-01',
                'district' => 'Mojoroto',
                'location_name' => 'Taman Sekartaji',
                'facility_type' => 'rth_taman',
                'green_area_m2' => 4500.00,
                'condition_status' => 'kritis',
            ],
            [
                'zone_code' => 'ZN-MJR-02',
                'district' => 'Mojoroto',
                'location_name' => 'TPS3R Bandar Lor',
                'facility_type' => 'tps3r',
                'green_area_m2' => 850.00,
                'condition_status' => 'baik',
            ],
            [
                'zone_code' => 'ZN-KTA-01',
                'district' => 'Kota',
                'location_name' => 'Hutan Kota Joyoboyo',
                'facility_type' => 'rth_taman',
                'green_area_m2' => 12000.00,
                'condition_status' => 'perlu_perawatan',
            ],
            [
                'zone_code' => 'ZN-PSN-01',
                'district' => 'Pesantren',
                'location_name' => 'Saluran Drainase Utama Bangsal',
                'facility_type' => 'drainase',
                'green_area_m2' => 600.00,
                'condition_status' => 'baik',
            ],
        ];

        foreach ($zones as $zone) {
            EcoZone::updateOrCreate(['zone_code' => $zone['zone_code']], $zone);
        }
    }
}