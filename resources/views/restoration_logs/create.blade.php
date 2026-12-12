@extends('layouts.app')
@section('title', 'Catat Penyelesaian Tugas')

@section('content')
<div class="card-modern mx-auto overflow-hidden" style="max-width: 720px;">
    <div class="p-4 bg-white border-bottom">
        <h5 class="fw-bold mb-0">Verifikasi Hasil Penanganan & Kalkulasi Dampak</h5>
        <small class="text-muted">Sistem otomatis menghitung kepatuhan SLA, efisiensi anggaran, dan memulihkan status zona</small>
    </div>
    <div class="p-4">
        <form action="{{ route('restoration-logs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Pilih Penugasan Aktif</label>
                    <select name="task_id" class="form-select" required>
                        <option value="">-- Pilih Tugas Lapangan --</option>
                        @foreach($activeTasks as $task)
                            <option value="{{ $task->id }}">
                                {{ $task->report->report_ticket }} | {{ $task->report->ecoZone->location_name }} (SLA: {{ $task->sla_deadline->format('d M Y H:i') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Waktu Selesai Penanganan</label>
                    <input type="datetime-local" name="completed_at" value="{{ old('completed_at', now()->format('Y-m-d\TH:i')) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Realisasi Limbah Terangkut (kg)</label>
                    <input type="number" step="0.1" name="actual_waste_collected_kg" value="{{ old('actual_waste_collected_kg', 50) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Luas Area / RTH Dipulihkan (m²)</label>
                    <input type="number" step="0.1" name="restored_area_m2" value="{{ old('restored_area_m2', 40) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Biaya Operasional Aktual (Rp)</label>
                    <input type="number" name="actual_cost" value="{{ old('actual_cost', 225000) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Foto Bukti Sesudah Pemulihan (Opsional, Maks. 2MB)</label>
                    <input type="file" name="after_photo" accept="image/*" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan Verifikasi Lapangan</label>
                    <textarea name="verification_notes" rows="3" class="form-control" placeholder="Jelaskan kondisi akhir area setelah pembersihan/pemulihan...">{{ old('verification_notes') }}</textarea>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('restoration-logs.index') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                <button type="submit" class="btn btn-eco px-4">Simpan & Selesaikan Tiket</button>
            </div>
        </form>
    </div>
</div>
@endsection