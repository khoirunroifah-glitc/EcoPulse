<?php

namespace App\Http\Controllers;

use App\Models\EcoZone;
use App\Models\EnvironmentalReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EnvironmentalReportController extends Controller
{
    public function index(): View
    {
        $reports = EnvironmentalReport::with(['ecoZone', 'reporter', 'cleanupTask'])
            ->latest()
            ->get();

        return view('environmental_reports.index', compact('reports'));
    }

    public function create(): View
    {
        $zones = EcoZone::orderBy('district')->get();
        return view('environmental_reports.create', compact('zones'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'eco_zone_id' => ['required', 'exists:eco_zones,id'],
            'incident_category' => ['required', 'in:sampah_liar,drainase_tersumbat,kerusakan_rth,pencemaran_air'],
            'severity' => ['required', 'in:low,medium,high,critical'],
            'description' => ['required', 'string', 'min:10'],
            'estimated_waste_kg' => ['required', 'numeric', 'min:0'],
            'before_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $photoPath = null;
        if ($request->hasFile('before_photo')) {
            $photoPath = $request->file('before_photo')->store('reports/before', 'public');
        }

        $ticket = 'ECO-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        $report = EnvironmentalReport::create([
            'report_ticket' => $ticket,
            'reporter_id' => Auth::id(),
            'eco_zone_id' => $validated['eco_zone_id'],
            'incident_category' => $validated['incident_category'],
            'severity' => $validated['severity'],
            'description' => $validated['description'],
            'estimated_waste_kg' => $validated['estimated_waste_kg'],
            'before_photo_path' => $photoPath,
            'status' => 'pending',
        ]);

        // Sinkronisasi status kondisi zona berdasarkan tingkat urgensi laporan
        $zone = EcoZone::find($validated['eco_zone_id']);
        if ($validated['severity'] === 'critical') {
            $zone->update(['condition_status' => 'kritis']);
        } elseif ($validated['severity'] === 'high' && $zone->condition_status === 'baik') {
            $zone->update(['condition_status' => 'perlu_perawatan']);
        }

        return redirect()->route('environmental-reports.index')
            ->with('success', 'Laporan berhasil dikirim dengan nomor tiket: ' . $report->report_ticket);
    }

    public function show(EnvironmentalReport $environmentalReport): View
    {
        $environmentalReport->load(['ecoZone', 'reporter', 'cleanupTask.officer', 'cleanupTask.restorationLog']);
        return view('environmental_reports.show', compact('environmentalReport'));
    }

    public function edit(EnvironmentalReport $environmentalReport): View|RedirectResponse
    {
        if ($environmentalReport->status !== 'pending') {
            return redirect()->route('environmental-reports.index')
                ->with('error', 'Laporan yang sudah ditugaskan atau selesai tidak dapat diubah.');
        }

        $zones = EcoZone::orderBy('district')->get();
        return view('environmental_reports.edit', compact('environmentalReport', 'zones'));
    }

    public function update(Request $request, EnvironmentalReport $environmentalReport): RedirectResponse
    {
        if ($environmentalReport->status !== 'pending') {
            return redirect()->route('environmental-reports.index')
                ->with('error', 'Laporan sudah diproses dan terkunci.');
        }

        $validated = $request->validate([
            'eco_zone_id' => ['required', 'exists:eco_zones,id'],
            'incident_category' => ['required', 'in:sampah_liar,drainase_tersumbat,kerusakan_rth,pencemaran_air'],
            'severity' => ['required', 'in:low,medium,high,critical'],
            'description' => ['required', 'string', 'min:10'],
            'estimated_waste_kg' => ['required', 'numeric', 'min:0'],
            'before_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('before_photo')) {
            if ($environmentalReport->before_photo_path) {
                Storage::disk('public')->delete($environmentalReport->before_photo_path);
            }
            $environmentalReport->before_photo_path = $request->file('before_photo')->store('reports/before', 'public');
        }

        $environmentalReport->update([
            'eco_zone_id' => $validated['eco_zone_id'],
            'incident_category' => $validated['incident_category'],
            'severity' => $validated['severity'],
            'description' => $validated['description'],
            'estimated_waste_kg' => $validated['estimated_waste_kg'],
            'before_photo_path' => $environmentalReport->before_photo_path,
        ]);

        return redirect()->route('environmental-reports.index')
            ->with('success', 'Laporan insiden berhasil diperbarui.');
    }

    public function destroy(EnvironmentalReport $environmentalReport): RedirectResponse
    {
        if ($environmentalReport->status !== 'pending') {
            return back()->with('error', 'Hanya laporan berstatus PENDING yang dapat dihapus.');
        }

        if ($environmentalReport->before_photo_path) {
            Storage::disk('public')->delete($environmentalReport->before_photo_path);
        }

        $environmentalReport->delete();
        return redirect()->route('environmental-reports.index')->with('success', 'Laporan berhasil dihapus.');
    }
}