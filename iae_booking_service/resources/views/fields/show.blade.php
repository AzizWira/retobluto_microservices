@extends('layouts.app')

@section('title', 'Detail Lapangan - IAE ARENALO')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Detail Lapangan</h3>
    </div>

    <a href="{{ route('fields.ui.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Lapangan</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="160">ID</th>
                        <td>{{ $field['id'] }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $field['name'] }}</td>
                    </tr>
                    <tr>
                        <th>Tipe</th>
                        <td>{{ ucfirst($field['type']) }}</td>
                    </tr>
                    <tr>
                        <th>Harga / Jam</th>
                        <td>Rp {{ number_format($field['price_per_hour'], 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $field['location'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($field['status'] === 'available')
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-warning text-dark">Maintenance</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Jadwal Booking Lapangan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Member</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr>
                                    <td>{{ $booking['id'] }}</td>
                                    <td>{{ $booking['member_name'] ?? '-' }}</td>
                                    <td>
                                        @if(!empty($booking['booking_date']))
                                            {{ \Carbon\Carbon::parse($booking['booking_date'])->locale('id')->translatedFormat('j F Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        {{ $booking['start_time'] ?? '-' }}
                                        -
                                        {{ $booking['end_time'] ?? '-' }}
                                        WIB
                                    </td>
                                    <td>
                                        @if(($booking['status'] ?? '') === 'booked')
                                            <span class="badge bg-primary">Booked</span>
                                        @elseif(($booking['status'] ?? '') === 'finished')
                                            <span class="badge bg-success">Finished</span>
                                        @elseif(($booking['status'] ?? '') === 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $booking['status'] ?? '-' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada jadwal booking untuk lapangan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection