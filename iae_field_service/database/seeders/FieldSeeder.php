<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        Field::truncate();

        $fields = [
            [
                'name' => 'Lapangan Futsal A',
                'type' => 'futsal',
                'price_per_hour' => 100000,
                'location' => 'Lantai 1 Area Indoor',
                'status' => 'available',
            ],
            [
                'name' => 'Lapangan Futsal B',
                'type' => 'futsal',
                'price_per_hour' => 120000,
                'location' => 'Lantai 1 Area Indoor',
                'status' => 'available',
            ],
            [
                'name' => 'Lapangan Badminton A',
                'type' => 'badminton',
                'price_per_hour' => 75000,
                'location' => 'Lantai 2 Area Indoor',
                'status' => 'available',
            ],
            [
                'name' => 'Lapangan Badminton B',
                'type' => 'badminton',
                'price_per_hour' => 80000,
                'location' => 'Lantai 2 Area Indoor',
                'status' => 'maintenance',
            ],
            [
                'name' => 'Lapangan Padel A',
                'type' => 'padel',
                'price_per_hour' => 150000,
                'location' => 'Lantai 3 Area Outdoor',
                'status' => 'available',
            ],
            [
                'name' => 'Lapangan Padel B',
                'type' => 'padel',
                'price_per_hour' => 175000,
                'location' => 'Lantai 3 Area Outdoor',
                'status' => 'maintenance',
            ],
        ];

        foreach ($fields as $field) {
            Field::create($field);
        }
    }
}