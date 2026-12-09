@extends('layouts.app')
@section('title', 'Penugasan Petugas & SLA')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="text-warning fw-bold small">MODUL ANGGOTA 3</span>
        <h4 class="fw-bold mb-0">Penugasan Petugas Lapangan & Target SLA</h4>
    </div>
    <a href="{{ route('cleanup-tasks.create') }}" class="btn btn-eco">
        <i class="bi bi-person-plus-fill me-1"></i> Buat Penugasan Baru
    </a>
</div>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Tiket Laporan</th>
                    <th>Zona Lokasi</th>
                    <th>Petugas Lapangan</th>
                    <th>Tenggat SLA</th>
                    <th>Pagu Anggaran</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td><span class="code-pill">{{ $task->report->report_ticket }}</span></td>
                    <td class="fw-semibold">{{ $task->report->ecoZone->location_name }}</td>
                    <td>{{ $task->officer->name }}</td>
                    <td><i class="bi bi-clock text-muted me-1"></i>{{ $task->sla_deadline->format('d M Y, H:i') }}</td>
                    <td class="fw-semibold">Rp {{ number_format($task->allocated_budget, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge-soft badge-soft-{{ $task->task_status === 'completed' ? 'success' : ($task->task_status === 'on_site' ? 'warning' : 'primary') }}">
                            {{ strtoupper(str_replace('_', ' ', $task->task_status)) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('cleanup-tasks.edit', $task) }}" class="btn btn-soft-action btn-outline-primary">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        @if($task->task_status !== 'completed')
                        <form action="{{ route('cleanup-tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan penugasan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-soft-action btn-outline-danger"><i class="bi bi-x-circle"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada penugasan lapangan aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection