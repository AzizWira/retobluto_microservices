@extends('layouts.app')

@section('title', 'Data Booking - IAE ARENALO')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Data Booking</h3>
    </div>

    <a href="{{ route('bookings.ui.create') }}" class="btn btn-primary">
        + Buat Booking
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('bookings.ui.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>
                        Booked
                    </option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>
                    <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>
                        Finished
                    </option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Booking</label>
                <input
                    type="date"
                    name="booking_date"
                    value="{{ request('booking_date') }}"
                    class="form-control"
                >
            </div>

            <div class="col-md-3">
                <label class="form-label">Tipe Lapangan</label>
                <select name="field_type" class="form-select">
                    <option value="">Semua Tipe</option>
                    <option value="futsal" {{ request('field_type') === 'futsal' ? 'selected' : '' }}>
                        Futsal
                    </option>
                    <option value="padel" {{ request('field_type') === 'padel' ? 'selected' : '' }}>
                        Padel
                    </option>
                    <option value="badminton" {{ request('field_type') === 'badminton' ? 'selected' : '' }}>
                        Badminton
                    </option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    Filter
                </button>

                <a href="{{ route('bookings.ui.index') }}" class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Daftar Booking</h5>
            <span class="badge bg-primary">
                Total: {{ $bookings->count() }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="70">No</th>
                        <th>Member</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Durasi</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th width="260">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $booking->member_name }}</div>
                                <small class="text-muted">Member ID: {{ $booking->member_id }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $booking->field_name }}</div>
                                <small class="text-muted">
                                    {{ ucfirst($booking->field_type) }} | Field ID: {{ $booking->field_id }}
                                </small>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($booking->booking_date)->locale('id')->translatedFormat('d F Y') }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                WIB
                            </td>
                            <td>{{ $booking->duration }} jam</td>
                            <td>
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($booking->status === 'booked')
                                    <span class="badge bg-primary">Booked</span>
                                @elseif($booking->status === 'finished')
                                    <span class="badge bg-success">Finished</span>
                                @elseif($booking->status === 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary">{{ $booking->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a
                                        href="{{ route('bookings.ui.show', $booking->id) }}"
                                        class="btn btn-sm btn-outline-info"
                                    >
                                        Detail
                                    </a>

                                    @if($booking->status === 'booked')
                                        <form
                                            id="cancel-booking-form-{{ $booking->id }}"
                                            method="POST"
                                            action="{{ route('bookings.ui.cancel', $booking->id) }}"
                                        >
                                            @csrf
                                        </form>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-warning"
                                            data-confirm
                                            data-form="cancel-booking-form-{{ $booking->id }}"
                                            data-message="Apakah Anda yakin ingin membatalkan booking ini?"
                                            data-button-text="Ya, Batalkan"
                                            data-button-class="btn-warning"
                                        >
                                            Cancel
                                        </button>

                                        <form
                                            id="finish-booking-form-{{ $booking->id }}"
                                            method="POST"
                                            action="{{ route('bookings.ui.finish', $booking->id) }}"
                                        >
                                            @csrf
                                        </form>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-success"
                                            data-confirm
                                            data-form="finish-booking-form-{{ $booking->id }}"
                                            data-message="Apakah Anda yakin ingin menyelesaikan booking ini?"
                                            data-button-text="Ya, Selesaikan"
                                            data-button-class="btn-success"
                                        >
                                            Finish
                                        </button>
                                    @endif

                                    @if($booking->status === 'cancelled')
                                        <form
                                            id="delete-booking-form-{{ $booking->id }}"
                                            method="POST"
                                            action="{{ route('bookings.ui.destroy', $booking->id) }}"
                                        >
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-confirm
                                            data-form="delete-booking-form-{{ $booking->id }}"
                                            data-message="Apakah Anda yakin ingin menghapus booking ini?"
                                            data-button-text="Ya, Hapus"
                                            data-button-class="btn-danger"
                                        >
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Data booking belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection