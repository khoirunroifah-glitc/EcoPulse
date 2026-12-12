@extends('layouts.app')
@section('title', 'Audit Pemulihan & Dampak')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="text-success fw-bold small">MODUL ANGGOTA 4</span>
        <h4 class="fw-bold mb-0">Log Verifikasi Pemulihan & Audit Dampak</h4>
    </div>
    <a href="{{ route('restoration-logs.create') }}" class="btn btn-eco">
        <i class="bi bi-clipboard-check-fill me-1"></i> Catat Penyelesaian Tugas
    </a>
</div>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Tiket</th>
                    <th>Zona Lokasi</th>
                    <th>Limbah Terangkut</th>
                    <th>Area Pulih</th>
                    <th>Efisiensi Biaya</th>
                    <th>Kepatuhan SLA</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                @php $saving = $log->cleanupTask->allocated_budget - $log->actual_cost; @endphp
                <tr>
                    <td><span class="code-pill">{{ $log->cleanupTask->report->report_ticket }}</span></td>
                    <td class="fw-semibold">{{ $log->cleanupTask->report->ecoZone->location_name }}</td>
                    <td class="fw-bold text-success">{{ number_format($log->actual_waste_collected_kg, 1) }} kg</td>
                    <td>{{ number_format($log->restored_area_m2, 1) }} m²</td>
                    <td class="fw-semibold {{ $saving >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $saving >= 0 ? '+' : '' }}Rp {{ number_format($saving, 0, ',', '.') }}
                    </td>
                    <td>
                        <span class="badge-soft badge-soft-{{ $log->is_sla_met ? 'success' : 'danger' }}">
                            {{ $log->is_sla_met ? 'TEPAT WAKTU' : 'TERLAMBAT' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('restoration-logs.edit', $log) }}" class="btn btn-soft-action btn-outline-primary">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('restoration-logs.destroy', $log) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus log pemulihan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-soft-action btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada catatan audit pemulihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection