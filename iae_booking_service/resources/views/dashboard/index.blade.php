@extends('layouts.app')

@section('title', 'Dashboard - IAE ARENALO')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Dashboard</h3>
    </div>

    <a href="{{ route('bookings.ui.create') }}" class="btn btn-primary">
        + Buat Booking
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Booking</p>
                <h3 class="mb-0">{{ $totalBookings }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Member</p>
                <h3 class="mb-0">{{ $totalMembers }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Lapangan</p>
                <h3 class="mb-0">{{ $totalFields }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Booking Aktif</p>
                <h3 class="mb-0 text-primary">{{ $bookedBookings }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Booking Selesai</p>
                <h3 class="mb-0 text-success">{{ $finishedBookings }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Booking Dibatalkan</p>
                <h3 class="mb-0 text-danger">{{ $cancelledBookings }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="mb-1">10 Booking Terbaru Aktif</h5>
                <p class="text-muted mb-0">
                    Menampilkan booking terbaru yang masih berjalan
                </p>
            </div>

            <a href="{{ route('bookings.ui.index') }}" class="btn btn-outline-primary">
                Lihat Semua Booking
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Member</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestActiveBookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $booking->member_name }}</div>
                                <small class="text-muted">Member ID: {{ $booking->member_id }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $booking->field_name }}</div>
                                <small class="text-muted">{{ ucfirst($booking->field_type) }}</small>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($booking->booking_date)->locale('id')->translatedFormat('j F Y') }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                WIB
                            </td>
                            <td>
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge bg-primary">Booked</span>
                            </td>
                            <td>
                                <a
                                    href="{{ route('bookings.ui.show', $booking->id) }}"
                                    class="btn btn-sm btn-outline-info"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Tidak ada booking aktif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection