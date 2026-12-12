<?php

namespace App\Http\Controllers;

use App\Models\CleanupTask;
use App\Models\RestorationLog;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RestorationLogController extends Controller
{
    public function index(): View
    {
        $logs = RestorationLog::with(['cleanupTask.report.ecoZone', 'verifier'])
            ->latest()
            ->get();

        return view('restoration_logs.index', compact('logs'));
    }

    public function create(): View
    {
        $activeTasks = CleanupTask::with(['report.ecoZone', 'officer'])
            ->where('task_status', '!=', 'completed')
            ->doesntHave('restorationLog')
            ->get();

        return view('restoration_logs.create', compact('activeTasks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'task_id' => ['required', 'exists:cleanup_tasks,id', 'unique:restoration_logs,task_id'],
            'completed_at' => ['required', 'date'],
            'actual_waste_collected_kg' => ['required', 'numeric', 'min:0'],
            'restored_area_m2' => ['required', 'numeric', 'min:0'],
            'actual_cost' => ['required', 'numeric', 'min:0'],
            'after_photo' => ['nullable', 'image', 'max:2048'],
            'verification_notes' => ['nullable', 'string'],
        ]);

        $task = CleanupTask::with('report.ecoZone')->findOrFail($validated['task_id']);
        $completedAt = Carbon::parse($validated['completed_at']);

        // Kalkulasi otomatis kepatuhan SLA
        $isSlaMet = $completedAt->lte($task->sla_deadline);

        $afterPhotoPath = null;
        if ($request->hasFile('after_photo')) {
            $afterPhotoPath = $request->file('after_photo')->store('reports/after', 'public');
        }

        DB::transaction(function () use ($validated, $task, $completedAt, $isSlaMet, $afterPhotoPath) {
            RestorationLog::create([
                'task_id' => $task->id,
                'verified_by' => Auth::id(),
                'completed_at' => $completedAt,
                'actual_waste_collected_kg' => $validated['actual_waste_collected_kg'],
                'restored_area_m2' => $validated['restored_area_m2'],
                'actual_cost' => $validated['actual_cost'],
                'is_sla_met' => $isSlaMet,
                'after_photo_path' => $afterPhotoPath,
                'verification_notes' => $validated['verification_notes'] ?? null,
            ]);

            $task->update(['task_status' => 'completed']);
            $task->report->update(['status' => 'resolved']);

            // Pulihkan status zona menjadi baik jika tidak ada laporan kritis/tinggi lain yang masih aktif
            $zone = $task->report->ecoZone;
            $hasOtherCritical = $zone->reports()
                ->where('id', '!=', $task->report->id)
                ->whereIn('status', ['pending', 'assigned'])
                ->whereIn('severity', ['high', 'critical'])
                ->exists();

            if (!$hasOtherCritical) {
                $zone->update(['condition_status' => 'baik']);
            }
        });

        return redirect()->route('restoration-logs.index')
            ->with('success', 'Log pemulihan tersimpan. Statistik dampak SDG 11 dan status zona otomatis diperbarui.');
    }

    public function edit(RestorationLog $restorationLog): View
    {
        $restorationLog->load('cleanupTask.report.ecoZone');
        return view('restoration_logs.edit', compact('restorationLog'));
    }

    public function update(Request $request, RestorationLog $restorationLog): RedirectResponse
    {
        $validated = $request->validate([
            'completed_at' => ['required', 'date'],
            'actual_waste_collected_kg' => ['required', 'numeric', 'min:0'],
            'restored_area_m2' => ['required', 'numeric', 'min:0'],
            'actual_cost' => ['required', 'numeric', 'min:0'],
            'after_photo' => ['nullable', 'image', 'max:2048'],
            'verification_notes' => ['nullable', 'string'],
        ]);

        $completedAt = Carbon::parse($validated['completed_at']);
        $isSlaMet = $completedAt->lte($restorationLog->cleanupTask->sla_deadline);

        if ($request->hasFile('after_photo')) {
            if ($restorationLog->after_photo_path) {
                Storage::disk('public')->delete($restorationLog->after_photo_path);
            }
            $restorationLog->after_photo_path = $request->file('after_photo')->store('reports/after', 'public');
        }

        $restorationLog->update([
            'completed_at' => $completedAt,
            'actual_waste_collected_kg' => $validated['actual_waste_collected_kg'],
            'restored_area_m2' => $validated['restored_area_m2'],
            'actual_cost' => $validated['actual_cost'],
            'is_sla_met' => $isSlaMet,
            'after_photo_path' => $restorationLog->after_photo_path,
            'verification_notes' => $validated['verification_notes'] ?? null,
        ]);

        return redirect()->route('restoration-logs.index')
            ->with('success', 'Data audit pemulihan berhasil diperbarui.');
    }

    public function destroy(RestorationLog $restorationLog): RedirectResponse
    {
        DB::transaction(function () use ($restorationLog) {
            if ($restorationLog->after_photo_path) {
                Storage::disk('public')->delete($restorationLog->after_photo_path);
            }

            $task = $restorationLog->cleanupTask;
            $task->update(['task_status' => 'on_site']);
            $task->report->update(['status' => 'assigned']);

            $restorationLog->delete();
        });

        return redirect()->route('restoration-logs.index')
            ->with('success', 'Log pemulihan dihapus dan status tugas dikembalikan ke ON SITE.');
    }
}