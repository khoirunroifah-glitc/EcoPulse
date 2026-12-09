@extends('layouts.app')
@section('title', 'Tambah Zona RTH')

@section('content')
<div class="card-modern mx-auto overflow-hidden" style="max-width: 680px;">
    <div class="p-4 bg-white border-bottom">
        <h5 class="fw-bold mb-0">Tambah Zona & Fasilitas Lingkungan</h5>
        <small class="text-muted">Daftarkan titik RTH, TPS3R, atau saluran drainase baru ke dalam sistem</small>
    </div>
    <div class="p-4">
        <form action="{{ route('eco-zones.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Zona</label>
                    <input type="text" name="zone_code" value="{{ old('zone_code') }}" placeholder="ZN-MJR-03" class="form-control" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Kecamatan</label>
                    <input type="text" name="district" value="{{ old('district') }}" placeholder="Mojoroto" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Nama Lokasi / Fasilitas</label>
                    <input type="text" name="location_name" value="{{ old('location_name') }}" placeholder="Taman Brantas" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Fasilitas</label>
                    <select name="facility_type" class="form-select" required>
                        <option value="rth_taman">RTH / Taman Kota</option>
                        <option value="tps3r">TPS3R / Bank Sampah</option>
                        <option value="drainase">Saluran Drainase</option>
                        <option value="biopori">Sumur Resapan / Biopori</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Luas Area Hijau (m²)</label>
                    <input type="number" step="0.01" name="green_area_m2" value="{{ old('green_area_m2', 0) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Status Kondisi Awal</label>
                    <select name="condition_status" class="form-select" required>
                        <option value="baik">Baik</option>
                        <option value="perlu_perawatan">Perlu Perawatan</option>
                        <option value="kritis">Kritis</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('eco-zones.index') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                <button type="submit" class="btn btn-eco px-4">Simpan Zona</button>
            </div>
        </form>
    </div>
</div>
@endsection