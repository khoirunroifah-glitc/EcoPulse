<?php

namespace App\Http\Controllers;

use App\Models\EcoZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EcoZoneController extends Controller
{
    public function index(): View
    {
        $zones = EcoZone::withCount('reports')->latest()->get();
        return view('eco_zones.index', compact('zones'));
    }

    public function create(): View
    {
        return view('eco_zones.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'zone_code' => ['required', 'string', 'max:30', 'unique:eco_zones,zone_code'],
            'district' => ['required', 'string', 'max:100'],
            'location_name' => ['required', 'string', 'max:150'],
            'facility_type' => ['required', 'in:rth_taman,tps3r,drainase,biopori'],
            'green_area_m2' => ['required', 'numeric', 'min:0'],
            'condition_status' => ['required', 'in:baik,perlu_perawatan,kritis'],
        ]);

        EcoZone::create($validated);

        return redirect()->route('eco-zones.index')
            ->with('success', 'Zona & fasilitas RTH berhasil ditambahkan.');
    }

    public function edit(EcoZone $ecoZone): View
    {
        return view('eco_zones.edit', compact('ecoZone'));
    }

    public function update(Request $request, EcoZone $ecoZone): RedirectResponse
    {
        $validated = $request->validate([
            'zone_code' => ['required', 'string', 'max:30', 'unique:eco_zones,zone_code,' . $ecoZone->id],
            'district' => ['required', 'string', 'max:100'],
            'location_name' => ['required', 'string', 'max:150'],
            'facility_type' => ['required', 'in:rth_taman,tps3r,drainase,biopori'],
            'green_area_m2' => ['required', 'numeric', 'min:0'],
            'condition_status' => ['required', 'in:baik,perlu_perawatan,kritis'],
        ]);

        $ecoZone->update($validated);

        return redirect()->route('eco-zones.index')
            ->with('success', 'Data zona berhasil diperbarui.');
    }

    public function destroy(EcoZone $ecoZone): RedirectResponse
    {
        if ($ecoZone->reports()->whereIn('status', ['pending', 'assigned'])->exists()) {
            return back()->with('error', 'Zona tidak dapat dihapus karena masih memiliki laporan insiden aktif.');
        }

        $ecoZone->delete();
        return redirect()->route('eco-zones.index')->with('success', 'Zona berhasil dihapus.');
    }
}