@extends('layouts.app')

@section('title', 'Detail Member - IAE ARENALO')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Detail Member</h3>
    </div>

    <a href="{{ route('members.ui.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Member</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="140">ID</th>
                        <td>{{ $member['id'] }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $member['name'] }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $member['email'] }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{ $member['phone'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td>{{ $member['address'] ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Histori Booking Member</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr>
                                    <td>{{ $booking['id'] }}</td>
                                    <td>{{ $booking['field_name'] ?? '-' }}</td>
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
                                        Belum ada histori booking.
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