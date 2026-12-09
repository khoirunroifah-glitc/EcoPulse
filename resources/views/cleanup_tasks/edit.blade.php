@extends('layouts.app')
@section('title', 'Edit Penugasan')

@section('content')
<div class="card mx-auto" style="max-width: 680px;">
    <div class="card-header bg-white fw-bold">Edit Penugasan Tiket: {{ $cleanupTask->report->report_ticket }}</div>
    <div class="card-body">
        <form action="{{ route('cleanup-tasks.update', $cleanupTask) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Petugas Lapangan</label>
                    <select name="officer_id" class="form-select" required>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}" {{ $cleanupTask->officer_id == $officer->id ? 'selected' : '' }}>{{ $officer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tenggat Waktu SLA</label>
                    <input type="datetime-local" name="sla_deadline" value="{{ old('sla_deadline', $cleanupTask->sla_deadline->format('Y-m-d\TH:i')) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pagu Anggaran (Rp)</label>
                    <input type="number" name="allocated_budget" value="{{ old('allocated_budget', $cleanupTask->allocated_budget) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status Tugas</label>
                    <select name="task_status" class="form-select" required>
                        @foreach(['scheduled' => 'Scheduled', 'on_site' => 'On Site (Di Lokasi)', 'completed' => 'Completed'] as $val => $label)
                            <option value="{{ $val }}" {{ $cleanupTask->task_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan Peralatan</label>
                    <textarea name="equipment_notes" rows="3" class="form-control">{{ old('equipment_notes', $cleanupTask->equipment_notes) }}</textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Penugasan</button>
                <a href="{{ route('cleanup-tasks.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection