@extends('layouts.app')

@section('title', 'Edit Lapangan - IAE ARENALO')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Edit Lapangan</h3>
    </div>

    <a href="{{ route('fields.ui.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('fields.ui.update', $field['id']) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lapangan</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $field['name']) }}"
                        class="form-control"
                        required
                    >

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipe Lapangan</label>
                    <select name="type" class="form-select" required>
                        <option value="futsal" {{ old('type', $field['type']) === 'futsal' ? 'selected' : '' }}>
                            Futsal
                        </option>
                        <option value="padel" {{ old('type', $field['type']) === 'padel' ? 'selected' : '' }}>
                            Padel
                        </option>
                        <option value="badminton" {{ old('type', $field['type']) === 'badminton' ? 'selected' : '' }}>
                            Badminton
                        </option>
                    </select>

                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Harga per Jam</label>
                    <input
                        type="number"
                        name="price_per_hour"
                        value="{{ old('price_per_hour', $field['price_per_hour']) }}"
                        class="form-control"
                        min="0"
                        required
                    >

                    @error('price_per_hour')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="available" {{ old('status', $field['status']) === 'available' ? 'selected' : '' }}>
                            Available
                        </option>
                        <option value="maintenance" {{ old('status', $field['status']) === 'maintenance' ? 'selected' : '' }}>
                            Maintenance
                        </option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Lokasi</label>
                    <input
                        type="text"
                        name="location"
                        value="{{ old('location', $field['location'] ?? '') }}"
                        class="form-control"
                    >

                    @error('location')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('fields.ui.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection