@extends('layouts.app')

@section('title', 'Data Lapangan - IAE ARENALO')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Data Lapangan</h3>
        <p class="text-muted mb-0">
            Data lapangan diambil dari Field Service.
        </p>
    </div>

    <a href="{{ route('fields.ui.create') }}" class="btn btn-primary">
        + Tambah Lapangan
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('fields.ui.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Tipe Lapangan</label>
                <select name="type" class="form-select">
                    <option value="">Semua Tipe</option>
                    <option value="futsal" {{ request('type') === 'futsal' ? 'selected' : '' }}>
                        Futsal
                    </option>
                    <option value="padel" {{ request('type') === 'padel' ? 'selected' : '' }}>
                        Padel
                    </option>
                    <option value="badminton" {{ request('type') === 'badminton' ? 'selected' : '' }}>
                        Badminton
                    </option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>
                        Available
                    </option>
                    <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>
                        Maintenance
                    </option>
                </select>
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    Filter
                </button>

                <a href="{{ route('fields.ui.index') }}" class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Daftar Lapangan</h5>
            <span class="badge bg-primary">Total: {{ count($fields) }}</span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="70">No</th>
                        <th>Nama Lapangan</th>
                        <th>Tipe</th>
                        <th>Harga / Jam</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fields as $field)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $field['name'] }}</div>
                                <small class="text-muted">Field ID: {{ $field['id'] }}</small>
                            </td>
                            <td>{{ ucfirst($field['type']) }}</td>
                            <td>Rp {{ number_format($field['price_per_hour'], 0, ',', '.') }}</td>
                            <td>{{ $field['location'] ?? '-' }}</td>
                            <td>
                                @if($field['status'] === 'available')
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-warning text-dark">Maintenance</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a
                                        href="{{ route('fields.ui.show', $field['id']) }}"
                                        class="btn btn-sm btn-outline-info"
                                    >
                                        Detail
                                    </a>
                                    <a
                                        href="{{ route('fields.ui.edit', $field['id']) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        id="delete-field-form-{{ $field['id'] }}"
                                        method="POST"
                                        action="{{ route('fields.ui.destroy', $field['id']) }}"
                                    >
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-confirm
                                        data-form="delete-field-form-{{ $field['id'] }}"
                                        data-message="Apakah Anda yakin ingin menghapus lapangan ini?"
                                        data-button-text="Ya, Hapus"
                                        data-button-class="btn-danger"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Data lapangan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-muted small">
            Catatan: kolom No adalah nomor urut tampilan. Field ID asli tetap ditampilkan di bawah nama lapangan.
        </div>
    </div>
</div>

@endsection