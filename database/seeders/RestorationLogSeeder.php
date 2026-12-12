<?php

namespace Database\Seeders;

use App\Models\CleanupTask;
use App\Models\EnvironmentalReport;
use App\Models\RestorationLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class RestorationLogSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = User::where('email', 'petugas@ecopulse.id')->first();
        $report1 = EnvironmentalReport::where('report_ticket', 'ECO-20261201-0001')->first();

        if (!$petugas || !$report1 || !$report1->cleanupTask) {
            return;
        }

        $task = $report1->cleanupTask;

        RestorationLog::updateOrCreate(
            ['task_id' => $task->id],
            [
                'verified_by' => $petugas->id,
                'completed_at' => now()->subDays(3),
                'actual_waste_collected_kg' => 152.50,
                'restored_area_m2' => 120.00,
                'actual_cost' => 375000,
                'is_sla_met' => true,
                'verification_notes' => 'Seluruh sampah plastik berhasil diangkut ke TPS3R dan area bahu jalan telah disemprot bersih.',
            ]
        );
    }
}