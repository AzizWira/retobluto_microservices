<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::truncate();

        $members = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '081234567890',
                'address' => 'Jl. Telekomunikasi No. 1, Bandung',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti.aminah@example.com',
                'phone' => '081234567891',
                'address' => 'Jl. Sukapura No. 10, Bandung',
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi.wijaya@example.com',
                'phone' => '081234567892',
                'address' => 'Jl. Buah Batu No. 25, Bandung',
            ],
            [
                'name' => 'Rina Kartika',
                'email' => 'rina.kartika@example.com',
                'phone' => '081234567893',
                'address' => 'Jl. Ciganitri No. 7, Bandung',
            ],
            [
                'name' => 'Dimas Pratama',
                'email' => 'dimas.pratama@example.com',
                'phone' => '081234567894',
                'address' => 'Jl. Soekarno Hatta No. 100, Bandung',
            ],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}