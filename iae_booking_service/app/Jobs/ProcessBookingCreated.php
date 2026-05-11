<?php

namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessBookingCreated implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $bookingId
    ) {}

    public function handle(): void
    {
        $booking = Booking::find($this->bookingId);

        if (!$booking) {
            $message = 'ASYNC BOOKING CREATED: Booking tidak ditemukan. Booking ID: ' . $this->bookingId;

            Log::warning($message);
            echo $message . PHP_EOL;

            return;
        }

        $message = 'ASYNC BOOKING CREATED: Booking berhasil diproses oleh Redis Queue. Booking ID: ' . $booking->id;

        Log::info($message, [
            'booking_id' => $booking->id,
            'member_id' => $booking->member_id ?? null,
            'field_id' => $booking->field_id ?? null,
            'status' => $booking->status ?? null,
            'processed_at' => now()->toDateTimeString(),
        ]);

        echo $message . PHP_EOL;
    }
}
