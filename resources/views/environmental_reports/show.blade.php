@extends('layouts.app')
@section('title', 'Detail Tiket ' . $environmentalReport->report_ticket)

@section('content')
<div class="card-modern mx-auto overflow-hidden" style="max-width: 840px;">
    <div class="p-4 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="code-pill mb-1 d-inline-block">{{ $environmentalReport->report_ticket }}</span>
            <h5 class="fw-bold mb-0">{{ $environmentalReport->ecoZone->location_name }} — Kec. {{ $environmentalReport->ecoZone->district }}</h5>
        </div>
        <span class="badge-soft badge-soft-{{ $environmentalReport->status === 'resolved' ? 'success' : ($environmentalReport->status === 'assigned' ? 'primary' : 'neutral') }}">
            STATUS: {{ strtoupper($environmentalReport->status) }}
        </span>
    </div>

    <div class="p-4">
        <!-- Ringkasan Info Utama -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border">
                    <small class="text-muted d-block">Pelapor & Kategori</small>
                    <div class="fw-bold">{{ $environmentalReport->reporter->name }}</div>
                    <small class="text-secondary">{{ str_replace('_', ' ', ucfirst($environmentalReport->incident_category)) }}</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border">
                    <small class="text-muted d-block">Tingkat Urgensi</small>
                    <div class="fw-bold text-uppercase">{{ $environmentalReport->severity }}</div>
                    <small class="text-secondary">Zona: {{ $environmentalReport->ecoZone->zone_code }}</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border">
                    <small class="text-muted d-block">Estimasi Limbah Awal</small>
                    <div class="fw-bold">{{ number_format($environmentalReport->estimated_waste_kg, 1) }} kg</div>
                    <small class="text-secondary">{{ $environmentalReport->created_at->format('d M Y, H:i') }}</small>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold text-uppercase small text-muted">Deskripsi Kondisi Lapangan</h6>
            <p class="mb-0 p-3 bg-light rounded-3 border">{{ $environmentalReport->description }}</p>
        </div>

        @if($environmentalReport->cleanupTask)
        <div class="p-3 rounded-4 border mb-4" style="background:#f8fafc;">
            <h6 class="fw-bold text-primary mb-2"><i class="bi bi-person-badge me-1"></i> Penugasan Lapangan & SLA</h6>
            <div class="row g-2 small">
                <div class="col-md-4">Petugas: <strong>{{ $environmentalReport->cleanupTask->officer->name }}</strong></div>
                <div class="col-md-4">Tenggat SLA: <strong>{{ $environmentalReport->cleanupTask->sla_deadline->format('d M Y H:i') }}</strong></div>
                <div class="col-md-4">Pagu Biaya: <strong>Rp {{ number_format($environmentalReport->cleanupTask->allocated_budget, 0, ',', '.') }}</strong></div>
            </div>
        </div>
        @endif

        @if($environmentalReport->cleanupTask?->restorationLog)
        @php $log = $environmentalReport->cleanupTask->restorationLog; @endphp
        <div class="p-3 rounded-4 border mb-4" style="background:#ecfdf5; border-color:#a7f3d0 !important;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-success mb-0"><i class="bi bi-patch-check-fill me-1"></i> Hasil Audit Pemulihan</h6>
                <span class="badge-soft badge-soft-{{ $log->is_sla_met ? 'success' : 'danger' }}">
                    {{ $log->is_sla_met ? 'SLA TEPAT WAKTU' : 'SLA TERLAMBAT' }}
                </span>
            </div>
            <div class="row g-2 small">
                <div class="col-md-4">Limbah Terangkut: <strong>{{ $log->actual_waste_collected_kg }} kg</strong></div>
                <div class="col-md-4">Area Pulih: <strong>{{ $log->restored_area_m2 }} m²</strong></div>
                <div class="col-md-4">Biaya Aktual: <strong>Rp {{ number_format($log->actual_cost, 0, ',', '.') }}</strong></div>
            </div>
        </div>
        @endif

        <!-- Galeri Perbandingan Before - After -->
        @if($environmentalReport->before_photo_path || $environmentalReport->cleanupTask?->restorationLog?->after_photo_path)
        <div class="row g-3 mb-4">
            @if($environmentalReport->before_photo_path)
            <div class="col-md-6">
                <div class="border rounded-3 p-2 bg-light">
                    <span class="badge bg-secondary mb-2">FOTO SEBELUM (BEFORE)</span>
                    <img src="{{ asset('storage/' . $environmentalReport->before_photo_path) }}" alt="Before" class="img-fluid rounded w-100" style="max-height:240px;object-fit:cover;">
                </div>
            </div>
            @endif
            @if($environmentalReport->cleanupTask?->restorationLog?->after_photo_path)
            <div class="col-md-6">
                <div class="border rounded-3 p-2 bg-light">
                    <span class="badge bg-success mb-2">FOTO SESUDAH (AFTER)</span>
                    <img src="{{ asset('storage/' . $environmentalReport->cleanupTask->restorationLog->after_photo_path) }}" alt="After" class="img-fluid rounded w-100" style="max-height:240px;object-fit:cover;">
                </div>
            </div>
            @endif
        </div>
        @endif

        <div class="pt-3 border-top">
            <a href="{{ route('environmental-reports.index') }}" class="btn btn-light border rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection