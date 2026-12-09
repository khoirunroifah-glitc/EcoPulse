@extends('layouts.app')
@section('title', 'Laporan Insiden Lingkungan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="text-primary fw-bold small">MODUL ANGGOTA 2</span>
        <h4 class="fw-bold mb-0">Laporan Insiden Lingkungan Warga</h4>
    </div>
    <a href="{{ route('environmental-reports.create') }}" class="btn btn-eco">
        <i class="bi bi-megaphone-fill me-1"></i> Buat Laporan Baru
    </a>
</div>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>No. Tiket</th>
                    <th>Zona Lokasi</th>
                    <th>Kategori</th>
                    <th>Urgensi</th>
                    <th>Est. Limbah</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                <tr>
                    <td><span class="code-pill">{{ $report->report_ticket }}</span></td>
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
                    <td class="fw-semibold">{{ number_format($report->estimated_waste_kg, 1) }} kg</td>
                    <td>
                        <span class="badge-soft badge-soft-{{ $report->status === 'resolved' ? 'success' : ($report->status === 'assigned' ? 'primary' : 'neutral') }}">
                            {{ strtoupper($report->status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('environmental-reports.show', $report) }}" class="btn btn-soft-action btn-outline-dark">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                        @if($report->status === 'pending')
                            <a href="{{ route('environmental-reports.edit', $report) }}" class="btn btn-soft-action btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('environmental-reports.destroy', $report) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-soft-action btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada laporan insiden masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection