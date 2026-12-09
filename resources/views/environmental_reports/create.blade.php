@extends('layouts.app')
@section('title', 'Buat Laporan Lingkungan')

@section('content')
<div class="card-modern mx-auto overflow-hidden" style="max-width: 720px;">
    <div class="p-4 bg-white border-bottom">
        <h5 class="fw-bold mb-0">Form Pelaporan Insiden Lingkungan</h5>
        <small class="text-muted">Nomor tiket pelacakan akan dibuat otomatis setelah laporan dikirim</small>
    </div>
    <div class="p-4">
        <form action="{{ route('environmental-reports.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Pilih Zona / Fasilitas RTH</label>
                    <select name="eco_zone_id" class="form-select" required>
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}" {{ old('eco_zone_id') == $zone->id ? 'selected' : '' }}>
                                {{ $zone->zone_code }} - {{ $zone->location_name }} ({{ $zone->district }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori Insiden</label>
                    <select name="incident_category" class="form-select" required>
                        <option value="sampah_liar">Tumpukan Sampah Liar</option>
                        <option value="drainase_tersumbat">Drainase / Selokan Tersumbat</option>
                        <option value="kerusakan_rth">Kerusakan Fasilitas RTH / Pohon</option>
                        <option value="pencemaran_air">Pencemaran Saluran Air</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tingkat Urgensi</label>
                    <select name="severity" class="form-select" required>
                        <option value="low">Low (Ringan)</option>
                        <option value="medium" selected>Medium (Sedang)</option>
                        <option value="high">High (Tinggi)</option>
                        <option value="critical">Critical (Darurat / Kritis)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Estimasi Volume Sampah / Puing (kg)</label>
                    <input type="number" step="0.1" name="estimated_waste_kg" value="{{ old('estimated_waste_kg', 25) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Kondisi Lapangan</label>
                    <textarea name="description" rows="3" class="form-control" placeholder="Jelaskan titik lokasi spesifik dan dampaknya bagi lingkungan sekitar..." required>{{ old('description') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Foto Bukti Kondisi Awal (Opsional, Maks. 2MB)</label>
                    <input type="file" name="before_photo" accept="image/*" class="form-control">
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('environmental-reports.index') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                <button type="submit" class="btn btn-eco px-4">Kirim Laporan</button>
            </div>
        </form>
    </div>
</div>
@endsection