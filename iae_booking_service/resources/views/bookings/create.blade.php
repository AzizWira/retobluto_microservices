@extends('layouts.app')

@section('title', 'Buat Booking - IAE ARENALO')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Buat Booking</h3>
    </div>

    <a href="{{ route('bookings.ui.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('bookings.ui.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Member</label>
                    <select name="member_id" class="form-select" required>
                        <option value="">Pilih Member</option>

                        @foreach($members as $member)
                            <option
                                value="{{ $member['id'] }}"
                                {{ old('member_id') == $member['id'] ? 'selected' : '' }}
                            >
                                {{ $member['name'] }} - {{ $member['email'] }}
                            </option>
                        @endforeach
                    </select>

                    @error('member_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <div class="form-text">
                        Data berasal dari Member Service.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Lapangan</label>
                    <select name="field_id" class="form-select" required>
                        <option value="">Pilih Lapangan</option>

                        @foreach($fields as $field)
                            <option
                                value="{{ $field['id'] }}"
                                {{ old('field_id') == $field['id'] ? 'selected' : '' }}
                                {{ ($field['status'] ?? '') !== 'available' ? 'disabled' : '' }}
                            >
                                {{ $field['name'] }}
                                - {{ ucfirst($field['type']) }}
                                - Rp {{ number_format($field['price_per_hour'], 0, ',', '.') }}/jam
                                @if(($field['status'] ?? '') !== 'available')
                                    (Maintenance)
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('field_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Booking</label>
                    <input
                        type="date"
                        name="booking_date"
                        value="{{ old('booking_date') }}"
                        class="form-control"
                        required
                    >

                    @error('booking_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jam Mulai</label>
                    <select name="start_time" class="form-select" required>
                        <option value="">Pilih Jam Mulai</option>

                        @for($hour = 0; $hour <= 23; $hour++)
                            @php
                                $time = str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
                            @endphp

                            <option value="{{ $time }}" {{ old('start_time') === $time ? 'selected' : '' }}>
                                {{ $time }} WIB
                            </option>
                        @endfor
                    </select>

                    <div class="form-text">
                        Pilih jam dalam format 24 jam.
                    </div>

                    @error('start_time')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jam Selesai</label>
                    <select name="end_time" class="form-select" required>
                        <option value="">Pilih Jam Selesai</option>

                        @for($hour = 0; $hour <= 23; $hour++)
                            @php
                                $time = str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
                            @endphp

                            <option value="{{ $time }}" {{ old('end_time') === $time ? 'selected' : '' }}>
                                {{ $time }} WIB
                            </option>
                        @endfor
                    </select>

                    <div class="form-text">
                        Jam selesai harus lebih besar dari jam mulai.
                    </div>

                    @error('end_time')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('bookings.ui.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Booking
                </button>
            </div>
        </form>
    </div>
</div>

@endsection