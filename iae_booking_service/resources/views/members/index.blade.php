@extends('layouts.app')

@section('title', 'Data Member - IAE ARENALO')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Data Member</h3>
    </div>

    <a href="{{ route('members.ui.create') }}" class="btn btn-primary">
        + Tambah Member
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('members.ui.index') }}" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label class="form-label">Cari Member</label>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Cari berdasarkan nama, email, no telepon, atau alamat"
                >
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    Cari
                </button>

                <a href="{{ route('members.ui.index') }}" class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Daftar Member</h5>
            <span class="badge bg-primary">Total: {{ count($members) }}</span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="70">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No Telepon</th>
                        <th>Alamat</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $member['name'] }}</div>
                                <small class="text-muted">Member ID: {{ $member['id'] }}</small>
                            </td>
                            <td>{{ $member['email'] }}</td>
                            <td>{{ $member['phone'] ?? '-' }}</td>
                            <td>{{ $member['address'] ?? '-' }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a
                                        href="{{ route('members.ui.show', $member['id']) }}"
                                        class="btn btn-sm btn-outline-info"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('members.ui.edit', $member['id']) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        id="delete-member-form-{{ $member['id'] }}"
                                        method="POST"
                                        action="{{ route('members.ui.destroy', $member['id']) }}"
                                    >
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-confirm
                                        data-form="delete-member-form-{{ $member['id'] }}"
                                        data-message="Apakah Anda yakin ingin menghapus member ini?"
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
                            <td colspan="6" class="text-center text-muted py-4">
                                Data member tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-muted small">
            Catatan: kolom No adalah nomor urut tampilan. Member ID asli ditampilkan di bawah nama.
        </div>
    </div>
</div>

@endsection