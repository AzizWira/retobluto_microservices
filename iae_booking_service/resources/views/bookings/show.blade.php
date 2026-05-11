@extends('layouts.app')

@section('title', 'Detail Booking - IAE ARENALO')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Detail Booking</h3>
    </div>

    <a href="{{ route('bookings.ui.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Booking</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered align-middle mb-0">
                    <tr>
                        <th width="220">ID Booking</th>
                        <td>{{ $booking->id }}</td>
                    </tr>

                    <tr>
                        <th>Member</th>
                        <td>
                            <div class="fw-semibold">{{ $booking->member_name }}</div>
                            <small class="text-muted">Member ID: {{ $booking->member_id }}</small>
                        </td>
                    </tr>

                    <tr>
                        <th>Lapangan</th>
                        <td>
                            <div class="fw-semibold">{{ $booking->field_name }}</div>
                            <small class="text-muted">
                                Field ID: {{ $booking->field_id }} |
                                Tipe: {{ ucfirst($booking->field_type) }}
                            </small>
                        </td>
                    </tr>

                    <tr>
                        <th>Tanggal Booking</th>
                        <td>
                            {{ \Carbon\Carbon::parse($booking->booking_date)->locale('id')->translatedFormat('j F Y') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Waktu</th>
                        <td>
                            {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                            WIB
                        </td>
                    </tr>

                    <tr>
                        <th>Durasi</th>
                        <td>{{ $booking->duration }} jam</td>
                    </tr>

                    <tr>
                        <th>Harga per Jam</th>
                        <td>Rp {{ number_format($booking->price_per_hour, 0, ',', '.') }}</td>
                    </tr>

                    <tr>
                        <th>Total Harga</th>
                        <td class="fw-semibold">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            @if($booking->status === 'booked')
                                <span class="badge bg-primary">Booked</span>
                            @elseif($booking->status === 'finished')
                                <span class="badge bg-success">Finished</span>
                            @elseif($booking->status === 'cancelled')
                                <span class="badge bg-danger">Cancelled</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Dibuat Pada</th>
                        <td>
                            {{ \Carbon\Carbon::parse($booking->created_at)->locale('id')->translatedFormat('j F Y, H:i') }} WIB
                        </td>
                    </tr>

                    <tr>
                        <th>Diperbarui Pada</th>
                        <td>
                            {{ \Carbon\Carbon::parse($booking->updated_at)->locale('id')->translatedFormat('j F Y, H:i') }} WIB
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Aksi Booking</h5>
            </div>

            <div class="card-body">
                @if($booking->status === 'booked')
                    <form
                        id="cancel-booking-detail-form-{{ $booking->id }}"
                        method="POST"
                        action="{{ route('bookings.ui.cancel', $booking->id) }}"
                    >
                        @csrf
                    </form>

                    <button
                        type="button"
                        class="btn btn-warning w-100 mb-2"
                        data-confirm
                        data-form="cancel-booking-detail-form-{{ $booking->id }}"
                        data-message="Apakah Anda yakin ingin membatalkan booking ini?"
                        data-button-text="Ya, Batalkan"
                        data-button-class="btn-warning"
                    >
                        Cancel Booking
                    </button>

                    <form
                        id="finish-booking-detail-form-{{ $booking->id }}"
                        method="POST"
                        action="{{ route('bookings.ui.finish', $booking->id) }}"
                    >
                        @csrf
                    </form>

                    <button
                        type="button"
                        class="btn btn-success w-100 mb-2"
                        data-confirm
                        data-form="finish-booking-detail-form-{{ $booking->id }}"
                        data-message="Apakah Anda yakin ingin menyelesaikan booking ini?"
                        data-button-text="Ya, Selesaikan"
                        data-button-class="btn-success"
                    >
                        Finish Booking
                    </button>
                @elseif($booking->status === 'cancelled')
                    <div class="alert alert-secondary mb-3">
                        Booking ini sudah berstatus
                        <strong>Cancelled</strong>,
                        sehingga aksi finish sudah tidak dapat dilakukan.
                    </div>
                @elseif($booking->status === 'finished')
                    <div class="alert alert-secondary mb-3">
                        Booking ini sudah berstatus
                        <strong>Finished</strong>,
                        sehingga aksi cancel sudah tidak dapat dilakukan.
                    </div>
                @else
                    <div class="alert alert-secondary mb-3">
                        Status booking tidak dikenali.
                    </div>
                @endif

                @if($booking->status === 'cancelled')
                    <form
                        id="delete-booking-detail-form-{{ $booking->id }}"
                        method="POST"
                        action="{{ route('bookings.ui.destroy', $booking->id) }}"
                    >
                        @csrf
                        @method('DELETE')
                    </form>

                    <button
                        type="button"
                        class="btn btn-outline-danger w-100"
                        data-confirm
                        data-form="delete-booking-detail-form-{{ $booking->id }}"
                        data-message="Apakah Anda yakin ingin menghapus booking ini?"
                        data-button-text="Ya, Hapus"
                        data-button-class="btn-danger"
                    >
                        Delete Booking
                    </button>
                @elseif($booking->status === 'booked' || $booking->status === 'finished')
                    <div class="alert alert-warning mb-0">
                        Booking hanya dapat dihapus jika status sudah
                        <strong>Cancelled</strong>.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection