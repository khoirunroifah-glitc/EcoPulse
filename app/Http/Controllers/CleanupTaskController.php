<?php

namespace App\Http\Controllers;

use App\Models\CleanupTask;
use App\Models\EnvironmentalReport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CleanupTaskController extends Controller
{
    public function index(): View
    {
        $tasks = CleanupTask::with(['report.ecoZone', 'officer', 'assigner'])
            ->latest()
            ->get();

        return view('cleanup_tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        $pendingReports = EnvironmentalReport::with('ecoZone')
            ->where('status', 'pending')
            ->doesntHave('cleanupTask')
            ->get();

        $officers = User::whereIn('role', ['petugas', 'admin'])->get();

        return view('cleanup_tasks.create', compact('pendingReports', 'officers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'report_id' => ['required', 'exists:environmental_reports,id', 'unique:cleanup_tasks,report_id'],
            'officer_id' => ['required', 'exists:users,id'],
            'sla_deadline' => ['required', 'date', 'after:now'],
            'allocated_budget' => ['required', 'numeric', 'min:0'],
            'equipment_notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            CleanupTask::create([
                'report_id' => $validated['report_id'],
                'officer_id' => $validated['officer_id'],
                'assigned_by' => Auth::id(),
                'sla_deadline' => $validated['sla_deadline'],
                'allocated_budget' => $validated['allocated_budget'],
                'equipment_notes' => $validated['equipment_notes'] ?? null,
                'task_status' => 'scheduled',
            ]);

            EnvironmentalReport::where('id', $validated['report_id'])
                ->update(['status' => 'assigned']);
        });

        return redirect()->route('cleanup-tasks.index')
            ->with('success', 'Penugasan petugas dan target SLA berhasil diterbitkan.');
    }

    public function edit(CleanupTask $cleanupTask): View
    {
        $officers = User::whereIn('role', ['petugas', 'admin'])->get();
        return view('cleanup_tasks.edit', compact('cleanupTask', 'officers'));
    }

    public function update(Request $request, CleanupTask $cleanupTask): RedirectResponse
    {
        $validated = $request->validate([
            'officer_id' => ['required', 'exists:users,id'],
            'sla_deadline' => ['required', 'date'],
            'allocated_budget' => ['required', 'numeric', 'min:0'],
            'equipment_notes' => ['nullable', 'string'],
            'task_status' => ['required', 'in:scheduled,on_site,completed'],
        ]);

        $cleanupTask->update($validated);

        return redirect()->route('cleanup-tasks.index')
            ->with('success', 'Data penugasan lapangan berhasil diperbarui.');
    }

    public function destroy(CleanupTask $cleanupTask): RedirectResponse
    {
        if ($cleanupTask->task_status === 'completed' || $cleanupTask->restorationLog()->exists()) {
            return back()->with('error', 'Penugasan yang sudah memiliki log audit pemulihan tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($cleanupTask) {
            $cleanupTask->report()->update(['status' => 'pending']);
            $cleanupTask->delete();
        });

        return redirect()->route('cleanup-tasks.index')
            ->with('success', 'Penugasan dibatalkan dan status laporan dikembalikan ke PENDING.');
    }
}