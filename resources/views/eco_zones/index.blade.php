@extends('layouts.app')
@section('title', 'Master Zona & RTH')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="text-success fw-bold small">MODUL ANGGOTA 1</span>
        <h4 class="fw-bold mb-0">Master Zona & Fasilitas Ruang Terbuka Hijau</h4>
    </div>
    <a href="{{ route('eco-zones.create') }}" class="btn btn-eco">
        <i class="bi bi-plus-lg me-1"></i> Tambah Zona Baru
    </a>
</div>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Kode Zona</th>
                    <th>Lokasi & Kecamatan</th>
                    <th>Jenis Fasilitas</th>
                    <th>Luas Area (m²)</th>
                    <th>Kondisi</th>
                    <th>Riwayat Laporan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($zones as $zone)
                <tr>
                    <td><span class="code-pill">{{ $zone->zone_code }}</span></td>
                    <td>
                        <div class="fw-semibold">{{ $zone->location_name }}</div>
                        <small class="text-muted"><i class="bi bi-geo-alt"></i> Kec. {{ $zone->district }}</small>
                    </td>
                    <td><span class="text-secondary fw-medium">{{ strtoupper(str_replace('_', ' ', $zone->facility_type)) }}</span></td>
                    <td class="fw-semibold">{{ number_format($zone->green_area_m2, 2) }} m²</td>
                    <td>
                        <span class="badge-soft badge-soft-{{ $zone->condition_status === 'kritis' ? 'danger' : ($zone->condition_status === 'perlu_perawatan' ? 'warning' : 'success') }}">
                            {{ strtoupper(str_replace('_', ' ', $zone->condition_status)) }}
                        </span>
                    </td>
                    <td><span class="badge bg-light text-dark border">{{ $zone->reports_count }} tiket</span></td>
                    <td class="text-end">
                        <a href="{{ route('eco-zones.edit', $zone) }}" class="btn btn-soft-action btn-outline-primary">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('eco-zones.destroy', $zone) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus zona ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-soft-action btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada data zona terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection