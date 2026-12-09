@extends('layouts.app')
@section('title', 'Dashboard Dampak SDG 11')

@section('content')
<!-- Header Banner -->
<div class="card-modern p-4 mb-4" style="background: linear-gradient(120deg, #064e3b 0%, #065f46 65%, #047857 100%); color: #fff;">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge rounded-pill bg-warning text-dark mb-2 fw-bold">
                <i class="bi bi-bar-chart-line-fill me-1"></i> SDG 11 REAL-TIME IMPACT MONITOR
            </span>
            <h2 class="fw-bold text-white mb-1">Ringkasan Dampak Ekologis & Efisiensi Kota</h2>
            <p class="text-white text-opacity-75 mb-0 small">
                Integrasi pemetaan zona hijau, pelaporan partisipatif warga, penugasan berbasis SLA, dan audit pemulihan lapangan.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('environmental-reports.create') }}" class="btn btn-warning fw-bold rounded-3 px-4 py-2 text-dark shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Laporkan Insiden Baru
            </a>
        </div>
    </div>
</div>

<!-- 4 Bento KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-modern kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="text-muted small fw-semibold d-block">Limbah Liar Terangkut</span>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($totalWasteCollected, 1) }} <small class="fs-6 text-muted fw-normal">kg</small></h3>
                </div>
                <div class="kpi-icon" style="background:#dcfce7;color:#15803d;">
                    <i class="bi bi-recycle"></i>
                </div>
            </div>
            <div class="small text-success fw-medium">
                <i class="bi bi-check2-circle"></i> {{ $resolvedReports }} dari {{ $totalReports }} laporan tuntas
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-modern kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="text-muted small fw-semibold d-block">Area RTH Dipulihkan</span>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($totalRestoredArea, 1) }} <small class="fs-6 text-muted fw-normal">m²</small></h3>
                </div>
                <div class="kpi-icon" style="background:#dbeafe;color:#1d4ed8;">
                    <i class="bi bi-tree-fill"></i>
                </div>
            </div>
            <div class="small text-muted">
                Total Aset Hijau: <strong class="text-dark">{{ number_format($totalGreenArea, 0) }} m²</strong>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-modern kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="text-muted small fw-semibold d-block">Kepatuhan Target SLA</span>
                    <h3 class="fw-bold mb-0 mt-1">{{ $slaComplianceRate }}%</h3>
                </div>
                <div class="kpi-icon" style="background:#fef3c7;color:#b45309;">
                    <i class="bi bi-stopwatch-fill"></i>
                </div>
            </div>
            <div class="small {{ $criticalZones > 0 ? 'text-danger fw-semibold' : 'text-success' }}">
                <i class="bi bi-geo-alt-fill"></i> {{ $criticalZones }} zona kritis dari {{ $totalZones }} zona
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-modern kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="text-muted small fw-semibold d-block">Efisiensi Anggaran</span>
                    <h3 class="fw-bold mb-0 mt-1">Rp {{ number_format($budgetSavings, 0, ',', '.') }}</h3>
                </div>
                <div class="kpi-icon" style="background:#ecfdf5;color:#065f46;">
                    <i class="bi bi-piggy-bank-fill"></i>
                </div>
            </div>
            <div class="small text-muted">
                Antrean Pending: <strong class="text-warning">{{ $pendingReports }} tiket</strong>
            </div>
        </div>
    </div>
</div>

<!-- Quick Access 4 Alur Kerja Tim -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('eco-zones.index') }}" class="card-modern p-3 d-block text-decoration-none h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="code-pill text-success">MODUL 01</span>
                <i class="bi bi-arrow-up-right text-muted"></i>
            </div>
            <div class="fw-bold text-dark mt-2">Master Zona & RTH</div>
            <small class="text-muted">Kelola titik hijau & status kondisi</small>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('environmental-reports.index') }}" class="card-modern p-3 d-block text-decoration-none h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="code-pill text-primary">MODUL 02</span>
                <i class="bi bi-arrow-up-right text-muted"></i>
            </div>
            <div class="fw-bold text-dark mt-2">Laporan Warga</div>
            <small class="text-muted">Tiket insiden & bukti foto awal</small>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('cleanup-tasks.index') }}" class="card-modern p-3 d-block text-decoration-none h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="code-pill text-warning">MODUL 03</span>
                <i class="bi bi-arrow-up-right text-muted"></i>
            </div>
            <div class="fw-bold text-dark mt-2">Penugasan SLA</div>
            <small class="text-muted">Alokasi petugas & pagu biaya</small>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('restoration-logs.index') }}" class="card-modern p-3 d-block text-decoration-none h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="code-pill text-dark">MODUL 04</span>
                <i class="bi bi-arrow-up-right text-muted"></i>
            </div>
            <div class="fw-bold text-dark mt-2">Audit Pemulihan</div>
            <small class="text-muted">Verifikasi hasil & kalkulasi SLA</small>
        </a>
    </div>
</div>

<!-- Tabel Laporan Terbaru -->
<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 bg-white border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0">Aktivitas Laporan Lingkungan Terbaru</h6>
            <small class="text-muted">5 tiket laporan terakhir yang masuk ke sistem</small>
        </div>
        <a href="{{ route('environmental-reports.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>No. Tiket</th>
                    <th>Zona / Lokasi</th>
                    <th>Kategori Insiden</th>
                    <th>Urgensi</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReports as $report)
                <tr>
                    <td>
                        <a href="{{ route('environmental-reports.show', $report) }}" class="code-pill text-decoration-none">
                            {{ $report->report_ticket }}
                        </a>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $report->ecoZone->location_name }}</div>
                        <small class="text-muted">{{ $report->ecoZone->district }}</small>
                    </td>
                    <td>{{ str_replace('_', ' ', ucfirst($report->incident_category)) }}</td>
                    <td>
                        <span class="badge-soft badge-soft-{{ $report->severity === 'critical' ? 'danger' : ($report->severity === 'high' ? 'warning' : 'neutral') }}">
                            {{ strtoupper($report->severity) }}
                        </span>
                    </td>
                    <td>{{ $report->reporter->name }}</td>
                    <td>
                        <span class="badge-soft badge-soft-{{ $report->status === 'resolved' ? 'success' : ($report->status === 'assigned' ? 'primary' : 'neutral') }}">
                            {{ strtoupper($report->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan insiden tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection