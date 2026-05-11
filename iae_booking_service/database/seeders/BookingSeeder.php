<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        Booking::truncate();

        $bookings = [
            [
                'member_id' => 1,
                'member_name' => 'Budi Santoso',
                'field_id' => 1,
                'field_name' => 'Lapangan Futsal A',
                'field_type' => 'futsal',
                'booking_date' => '2026-05-02',
                'start_time' => '10:00',
                'end_time' => '12:00',
                'duration' => 2,
                'price_per_hour' => 100000,
                'total_price' => 200000,
                'status' => 'booked',
            ],
            [
                'member_id' => 2,
                'member_name' => 'Siti Aminah',
                'field_id' => 3,
                'field_name' => 'Lapangan Badminton A',
                'field_type' => 'badminton',
                'booking_date' => '2026-05-02',
                'start_time' => '13:00',
                'end_time' => '15:00',
                'duration' => 2,
                'price_per_hour' => 75000,
                'total_price' => 150000,
                'status' => 'booked',
            ],
            [
                'member_id' => 3,
                'member_name' => 'Andi Wijaya',
                'field_id' => 5,
                'field_name' => 'Lapangan Padel A',
                'field_type' => 'padel',
                'booking_date' => '2026-05-03',
                'start_time' => '09:00',
                'end_time' => '11:00',
                'duration' => 2,
                'price_per_hour' => 150000,
                'total_price' => 300000,
                'status' => 'booked',
            ],
            [
                'member_id' => 4,
                'member_name' => 'Rina Kartika',
                'field_id' => 2,
                'field_name' => 'Lapangan Futsal B',
                'field_type' => 'futsal',
                'booking_date' => '2026-05-03',
                'start_time' => '15:00',
                'end_time' => '17:00',
                'duration' => 2,
                'price_per_hour' => 120000,
                'total_price' => 240000,
                'status' => 'finished',
            ],
            [
                'member_id' => 5,
                'member_name' => 'Dimas Pratama',
                'field_id' => 1,
                'field_name' => 'Lapangan Futsal A',
                'field_type' => 'futsal',
                'booking_date' => '2026-05-04',
                'start_time' => '08:00',
                'end_time' => '10:00',
                'duration' => 2,
                'price_per_hour' => 100000,
                'total_price' => 200000,
                'status' => 'cancelled',
            ],
            [
                'member_id' => 1,
                'member_name' => 'Budi Santoso',
                'field_id' => 3,
                'field_name' => 'Lapangan Badminton A',
                'field_type' => 'badminton',
                'booking_date' => '2026-05-04',
                'start_time' => '11:00',
                'end_time' => '12:00',
                'duration' => 1,
                'price_per_hour' => 75000,
                'total_price' => 75000,
                'status' => 'booked',
            ],
        ];

        foreach ($bookings as $booking) {
            Booking::create($booking);
        }
    }
}