<?php

namespace App\Http\Controllers;

use App\Models\CleanupTask;
use App\Models\EcoZone;
use App\Models\EnvironmentalReport;
use App\Models\RestorationLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalZones = EcoZone::count();
        $criticalZones = EcoZone::where('condition_status', 'kritis')->count();
        $totalGreenArea = EcoZone::sum('green_area_m2');

        $totalReports = EnvironmentalReport::count();
        $pendingReports = EnvironmentalReport::where('status', 'pending')->count();
        $resolvedReports = EnvironmentalReport::where('status', 'resolved')->count();

        $totalWasteCollected = RestorationLog::sum('actual_waste_collected_kg');
        $totalRestoredArea = RestorationLog::sum('restored_area_m2');

        $totalLogs = RestorationLog::count();
        $slaMetCount = RestorationLog::where('is_sla_met', true)->count();
        $slaComplianceRate = $totalLogs > 0 ? round(($slaMetCount / $totalLogs) * 100, 1) : 100;

        $totalAllocated = CleanupTask::where('task_status', 'completed')->sum('allocated_budget');
        $totalActualCost = RestorationLog::sum('actual_cost');
        $budgetSavings = $totalAllocated - $totalActualCost;

        $recentReports = EnvironmentalReport::with(['ecoZone', 'reporter'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalZones',
            'criticalZones',
            'totalGreenArea',
            'totalReports',
            'pendingReports',
            'resolvedReports',
            'totalWasteCollected',
            'totalRestoredArea',
            'slaComplianceRate',
            'budgetSavings',
            'recentReports'
        ));
    }
}