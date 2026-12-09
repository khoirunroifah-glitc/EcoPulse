@extends('layouts.app')
@section('title', 'Buat Penugasan SLA')

@section('content')
<div class="card-modern mx-auto overflow-hidden" style="max-width: 680px;">
    <div class="p-4 bg-white border-bottom">
        <h5 class="fw-bold mb-0">Terbitkan Penugasan Petugas Lapangan</h5>
        <small class="text-muted">Tetapkan petugas penanggung jawab, tenggat waktu SLA, dan pagu operasional</small>
    </div>
    <div class="p-4">
        <form action="{{ route('cleanup-tasks.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Pilih Tiket Laporan (Pending)</label>
                    <select name="report_id" class="form-select" required>
                        <option value="">-- Pilih Tiket Laporan --</option>
                        @foreach($pendingReports as $rep)
                            <option value="{{ $rep->id }}">
                                {{ $rep->report_ticket }} | {{ $rep->ecoZone->location_name }} ({{ strtoupper($rep->severity) }} - {{ $rep->estimated_waste_kg }} kg)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Petugas Lapangan</label>
                    <select name="officer_id" class="form-select" required>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}">{{ $officer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tenggat Waktu SLA</label>
                    <input type="datetime-local" name="sla_deadline" value="{{ old('sla_deadline', now()->addHours(24)->format('Y-m-d\TH:i')) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Pagu Anggaran Operasional (Rp)</label>
                    <input type="number" name="allocated_budget" value="{{ old('allocated_budget', 300000) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Instruksi & Kebutuhan Armada/Alat</label>
                    <textarea name="equipment_notes" rows="3" class="form-control" placeholder="Contoh: Bawa armada pickup, sarung tangan tebal, dan karung pilah.">{{ old('equipment_notes') }}</textarea>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('cleanup-tasks.index') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                <button type="submit" class="btn btn-eco px-4">Tugaskan Petugas</button>
            </div>
        </form>
    </div>
</div>
@endsection