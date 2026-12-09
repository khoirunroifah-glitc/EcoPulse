@extends('layouts.app')
@section('title', 'Edit Laporan Lingkungan')

@section('content')
<div class="card-modern mx-auto overflow-hidden" style="max-width: 720px;">
    <div class="p-4 bg-white border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0">Edit Laporan Insiden</h5>
            <small class="text-muted">Perubahan hanya diizinkan selama tiket berstatus PENDING</small>
        </div>
        <span class="code-pill">{{ $environmentalReport->report_ticket }}</span>
    </div>
    <div class="p-4">
        <form action="{{ route('environmental-reports.update', $environmentalReport) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Pilih Zona / Fasilitas RTH</label>
                    <select name="eco_zone_id" class="form-select" required>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}" {{ $environmentalReport->eco_zone_id == $zone->id ? 'selected' : '' }}>
                                {{ $zone->zone_code }} - {{ $zone->location_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori Insiden</label>
                    <select name="incident_category" class="form-select" required>
                        @foreach(['sampah_liar' => 'Tumpukan Sampah Liar', 'drainase_tersumbat' => 'Drainase Tersumbat', 'kerusakan_rth' => 'Kerusakan RTH', 'pencemaran_air' => 'Pencemaran Air'] as $val => $label)
                            <option value="{{ $val }}" {{ $environmentalReport->incident_category === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tingkat Urgensi</label>
                    <select name="severity" class="form-select" required>
                        @foreach(['low', 'medium', 'high', 'critical'] as $sev)
                            <option value="{{ $sev }}" {{ $environmentalReport->severity === $sev ? 'selected' : '' }}>{{ strtoupper($sev) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Estimasi Volume Sampah (kg)</label>
                    <input type="number" step="0.1" name="estimated_waste_kg" value="{{ old('estimated_waste_kg', $environmentalReport->estimated_waste_kg) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Kondisi</label>
                    <textarea name="description" rows="3" class="form-control" required>{{ old('description', $environmentalReport->description) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Ganti Foto Kondisi Awal (Opsional)</label>
                    <input type="file" name="before_photo" accept="image/*" class="form-control">
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('environmental-reports.index') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                <button type="submit" class="btn btn-eco px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection