<?php

namespace Database\Seeders;

use App\Models\CleanupTask;
use App\Models\EnvironmentalReport;
use App\Models\User;
use Illuminate\Database\Seeder;

class CleanupTaskSeeder extends Seeder
{
    public function run(): void
    {
        $koordinator = User::where('email', 'koordinator@ecopulse.id')->first();
        $petugas = User::where('email', 'petugas@ecopulse.id')->first();
        $report1 = EnvironmentalReport::where('report_ticket', 'ECO-20261201-0001')->first();
        $report2 = EnvironmentalReport::where('report_ticket', 'ECO-20261205-0002')->first();

        if (!$koordinator || !$petugas || !$report1 || !$report2) {
            return;
        }

        CleanupTask::updateOrCreate(
            ['report_id' => $report1->id],
            [
                'officer_id' => $petugas->id,
                'assigned_by' => $koordinator->id,
                'sla_deadline' => now()->subDays(2),
                'allocated_budget' => 500000,
                'equipment_notes' => '1 unit truk angkut mini, karung pilah, dan alat pelindung diri.',
                'task_status' => 'completed',
            ]
        );

        CleanupTask::updateOrCreate(
            ['report_id' => $report2->id],
            [
                'officer_id' => $petugas->id,
                'assigned_by' => $koordinator->id,
                'sla_deadline' => now()->addHours(24),
                'allocated_budget' => 350000,
                'equipment_notes' => 'Gergaji mesin dahan dan bibit tanaman penutup tanah.',
                'task_status' => 'on_site',
            ]
        );
    }
}