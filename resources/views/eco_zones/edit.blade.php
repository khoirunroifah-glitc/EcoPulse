@extends('layouts.app')
@section('title', 'Edit Zona RTH')

@section('content')
<div class="card-modern mx-auto overflow-hidden" style="max-width: 680px;">
    <div class="p-4 bg-white border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0">Edit Zona Lingkungan</h5>
            <small class="text-muted">Perbarui parameter luasan atau status kelayakan zona</small>
        </div>
        <span class="code-pill">{{ $ecoZone->zone_code }}</span>
    </div>
    <div class="p-4">
        <form action="{{ route('eco-zones.update', $ecoZone) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Zona</label>
                    <input type="text" name="zone_code" value="{{ old('zone_code', $ecoZone->zone_code) }}" class="form-control" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Kecamatan</label>
                    <input type="text" name="district" value="{{ old('district', $ecoZone->district) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Nama Lokasi / Fasilitas</label>
                    <input type="text" name="location_name" value="{{ old('location_name', $ecoZone->location_name) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Fasilitas</label>
                    <select name="facility_type" class="form-select" required>
                        @foreach(['rth_taman' => 'RTH / Taman Kota', 'tps3r' => 'TPS3R / Bank Sampah', 'drainase' => 'Saluran Drainase', 'biopori' => 'Sumur Resapan / Biopori'] as $val => $label)
                            <option value="{{ $val }}" {{ $ecoZone->facility_type === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Luas Area (m²)</label>
                    <input type="number" step="0.01" name="green_area_m2" value="{{ old('green_area_m2', $ecoZone->green_area_m2) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Status Kondisi</label>
                    <select name="condition_status" class="form-select" required>
                        @foreach(['baik' => 'Baik', 'perlu_perawatan' => 'Perlu Perawatan', 'kritis' => 'Kritis'] as $val => $label)
                            <option value="{{ $val }}" {{ $ecoZone->condition_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('eco-zones.index') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                <button type="submit" class="btn btn-eco px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection