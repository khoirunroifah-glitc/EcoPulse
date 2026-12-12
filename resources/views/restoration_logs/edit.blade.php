@extends('layouts.app')
@section('title', 'Edit Audit Pemulihan')

@section('content')
<div class="card-modern mx-auto overflow-hidden" style="max-width: 720px;">
    <div class="p-4 bg-white border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0">Edit Log Audit Pemulihan</h5>
            <small class="text-muted">Perbarui angka realisasi lapangan atau bukti foto akhir</small>
        </div>
        <span class="code-pill">{{ $restorationLog->cleanupTask->report->report_ticket }}</span>
    </div>
    <div class="p-4">
        <form action="{{ route('restoration-logs.update', $restorationLog) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Waktu Selesai</label>
                    <input type="datetime-local" name="completed_at" value="{{ old('completed_at', $restorationLog->completed_at->format('Y-m-d\TH:i')) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Realisasi Limbah Terangkut (kg)</label>
                    <input type="number" step="0.1" name="actual_waste_collected_kg" value="{{ old('actual_waste_collected_kg', $restorationLog->actual_waste_collected_kg) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Luas Area Dipulihkan (m²)</label>
                    <input type="number" step="0.1" name="restored_area_m2" value="{{ old('restored_area_m2', $restorationLog->restored_area_m2) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Biaya Aktual (Rp)</label>
                    <input type="number" name="actual_cost" value="{{ old('actual_cost', $restorationLog->actual_cost) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Ganti Foto Bukti Sesudah (Opsional)</label>
                    <input type="file" name="after_photo" accept="image/*" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan Verifikasi</label>
                    <textarea name="verification_notes" rows="3" class="form-control">{{ old('verification_notes', $restorationLog->verification_notes) }}</textarea>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('restoration-logs.index') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                <button type="submit" class="btn btn-eco px-4">Perbarui Log Audit</button>
            </div>
        </form>
    </div>
</div>
@endsection